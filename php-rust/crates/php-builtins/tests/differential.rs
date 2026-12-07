//! Differential test: builtins' stdout vs the real PHP 8.5.7 CLI (the oracle).
//!
//! Focus is var_dump formatting (incl. shortest-roundtrip floats, INF/NAN/-0)
//! plus the inspection/cast builtins. Snippets are bare PHP run via `php -n -r`;
//! arrays are built with `(array)` casts since array literals are not lowered
//! until step 7. Skipped if no oracle is available.

use std::path::Path;
use std::process::Command;

use php_builtins::registry;
use php_runtime::run_source_with;

const CORPUS: &[&str] = &[
    // var_dump scalars + int/float result types
    "var_dump(42);",
    "var_dump(-7);",
    "var_dump(0);",
    "var_dump(1.5);",
    "var_dump(1.0);",
    "var_dump(100.0);",
    "var_dump(0.1 + 0.2);",
    "var_dump(1 / 3);",
    "var_dump(1e20);",
    "var_dump(1e-7);",
    "var_dump(-0.0);",
    "var_dump(1e308 * 10);",                  // INF
    "var_dump(-1e308 * 10);",                 // -INF
    "var_dump((1e308 * 10) - (1e308 * 10));", // NAN
    "var_dump(true);",
    "var_dump(false);",
    "var_dump(null);",
    "var_dump('hello');",
    "var_dump('');",
    "var_dump(1, 'x', true, null);",
    // var_dump arrays via (array) cast
    "var_dump((array)5);",
    "var_dump((array)'x');",
    "var_dump((array)null);",
    // var_dump array literals (step 7): recursive + nested + keyed
    "var_dump([1, 'two', 3.5]);",
    "var_dump(['a' => 1, 'b' => [2, 3]]);",
    "var_dump([]);",
    "var_dump(['x' => true, 'y' => null]);",
    "var_dump([5 => 'a', 'b', 10 => 'c', 'd']);",
    "$a = [1, 2]; $a[] = 3; unset($a[0]); var_dump($a);",
    // strlen / gettype
    "echo strlen('hello');",
    "echo strlen('');",
    "echo strlen(12345);",
    "echo gettype(1), '/', gettype(1.5), '/', gettype('x'), '/', gettype(true), '/', gettype(null);",
    // is_* predicates
    "var_dump(is_int(1), is_int(1.0), is_string('a'), is_bool(true), is_null(null), is_float(1.5));",
    "var_dump(is_array((array)1), is_scalar(1), is_scalar((array)1));",
    "var_dump(is_numeric('123'), is_numeric('1.5e3'), is_numeric('12abc'), is_numeric('abc'), is_numeric(42));",
    // value casts
    "echo intval('42abc'), '/', intval(3.9);",
    "echo floatval('1.5x');",
    "var_dump(strval(42), strval(1.5), strval(true));",
    "var_dump(boolval(0), boolval('a'), boolval(''));",
    // SplFileObject line iteration (flags, trailing "" line, seek/key counting)
    r#"$f = new SplTempFileObject(); $f->fwrite("a\nb\r\n\nc\n"); foreach ([0, 1, 2, 4, 5, 7] as $fl) { $f->setFlags($fl); foreach ($f as $k => $l) { echo $k, json_encode($l); } echo '|'; }"#,
    r#"$f = new SplTempFileObject(); $f->fwrite("a\nb\n\nc\n"); foreach ([0, 2, 3, 9] as $s) { $f->seek($s); echo $f->key(), json_encode($f->current()), json_encode($f->valid()); } $f->rewind(); echo json_encode($f->fgets()), $f->key(); $f->next(); echo $f->key(), json_encode((string) $f);"#,
    // READ_CSV records spanning lines, SKIP_EMPTY, stored CSV control
    r#"$f = new SplTempFileObject(); $f->fwrite("a,\"b\nc\"\n1;2\n\nx\n"); foreach ([8, 8 | 1 | 4, 8 | 2 | 4] as $fl) { $f->setFlags($fl); foreach ($f as $k => $r) { echo $k, json_encode($r); } echo '|'; } $f->setCsvControl(';', '"', ''); $f->setFlags(0); $f->rewind(); echo json_encode($f->fgetcsv()), json_encode($f->fgetcsv());"#,
    // named args skipping defaulted params (Laravel ValidationRuleParser)
    r#"echo json_encode(str_getcsv('a,"b\"c",d', escape: '\\')), json_encode(str_getcsv("'a;b';c", ';', escape: '', enclosure: "'"));"#,
    // htmlspecialchars/htmlentities: double_encode per doctype table, UTF-8 validation
    r#"foreach (["é&amp;&lt;&#39;&bogus;&nbsp;&Alpha;&apos;&x;", "a\x80b", "x\xE2\x82y", "\xED\xA0\x80z", "\xF4\x90\x80\x80"] as $s) foreach ([ENT_QUOTES | ENT_SUBSTITUTE, ENT_QUOTES, ENT_QUOTES | ENT_IGNORE, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE] as $f) echo bin2hex(htmlspecialchars($s, $f, null, false)), ',', bin2hex(htmlentities($s, $f, 'UTF-8', false)), ' ';"#,
    // named args skipping defaulted json/html params
    r#"echo json_encode(json_decode('{"a":{"b":1}}', flags: JSON_OBJECT_AS_ARRAY)), json_encode(['a' => 1], depth: 1), htmlspecialchars("<'é&amp;", double_encode: false), str_pad('a', 4, pad_type: STR_PAD_LEFT), substr_count('aXbXc', 'X', length: 3);"#,
    // DateTime::createFromFormat returns the called class (Carbon::instance)
    r#"class A extends DateTime { static function mk() { return parent::createFromFormat('U', '0'); } } class B extends A {} class I extends DateTimeImmutable {} echo get_class(A::mk()), get_class(B::mk()), get_class(B::createFromFormat('Y', '2020')), get_class(I::createFromFormat('!d/m/Y', '04/03/2026')), I::createFromFormat('Y-m-d H:i:s', '2026-03-04 05:06:07', new DateTimeZone('Europe/Zurich'))->format('c');"#,
    // openssl symmetric ciphers (AES family, pure-Rust; Laravel's Encrypter)
    r#"$k = str_repeat('k', 32); $iv = str_repeat('i', 16); $d = 'The quick brown fox jumps over the lazy dog!'; foreach (['aes-128-cbc', 'AES-192-CBC', 'aes-256-ecb', 'aes-256-ctr', 'aes-256-ofb', 'aes-256-cfb', 'aes-256-cfb8', 'aes-128-cfb1', 'aes128'] as $c) { $n = openssl_cipher_iv_length($c); $e = openssl_encrypt($d, $c, $k, 0, substr($iv, 0, $n)); echo $c, $n, openssl_cipher_key_length($c), ' ', $e, ' ', openssl_decrypt($e, $c, $k, 0, substr($iv, 0, $n)) === $d ? 'ok' : 'BAD', "\n"; }"#,
    r#"$k = 'short'; $d = str_repeat('a', 32); foreach ([[str_repeat('g', 12), 16, ''], ['abcd', 8, 'aad'], [str_repeat('n', 16), 3, 'x']] as [$n, $tl, $aad]) { $t = null; $e = openssl_encrypt($d, 'aes-256-gcm', $k, OPENSSL_RAW_DATA, $n, $t, $aad, $tl); echo bin2hex($e), ' ', bin2hex($t), ' ', var_export(openssl_decrypt($e, 'aes-256-gcm', $k, OPENSSL_RAW_DATA, $n, $t, $aad), true), ' ', var_export(openssl_decrypt($e, 'aes-256-gcm', $k, OPENSSL_RAW_DATA, $n, strrev($t), $aad), true), "\n"; }"#,
    r#"$k = str_repeat('k', 32); $iv = str_repeat('i', 16); echo bin2hex(openssl_encrypt(str_repeat('a', 32), 'aes-256-cbc', $k, OPENSSL_ZERO_PADDING | OPENSSL_RAW_DATA, $iv)), var_export(openssl_encrypt('abc', 'aes-256-cbc', $k, OPENSSL_ZERO_PADDING, $iv), true), var_export(openssl_decrypt(str_repeat('z', 16), 'aes-256-cbc', $k, OPENSSL_RAW_DATA, $iv), true), bin2hex(openssl_decrypt(openssl_encrypt('hi', 'aes-256-cbc', $k, 1, $iv), 'aes-256-cbc', $k, 3, $iv)), bin2hex(openssl_encrypt('', 'aes-128-gcm', $k, 0, str_repeat('g', 12), $t)), bin2hex($t);"#,
    // nested writes through ArrayAccess builtins (Laravel's WeakMap caches)
    r#"$m = new WeakMap; $o = new stdClass; $m[$o] = []; $m[$o]['k'][] = 1; $m[$o]['k'][] = 2; echo json_encode($m[$o]);"#,
    r#"$a = new ArrayObject(['x' => []]); $a['x']['y'] = 3; unset($a['x']['y']); $a['x']['z'] = 4; echo json_encode($a->getArrayCopy());"#,
    // spl_array __serialize shape [flags, storage, members, iteratorClass]; (array) = storage
    r#"class M extends ArrayObject { public $x = 5; } $m = new M([3]); $m->x = 6; $s = serialize($m); $u = unserialize($s); echo serialize(new ArrayObject([1, 'k' => 'v'])), serialize(new ArrayIterator([1])), $s, $u->x, count($u), json_encode($u->getArrayCopy()), json_encode((array) $u); foreach (unserialize(serialize(new ArrayIterator([7, 8]))) as $k => $v) echo $k, $v;"#,
    // substr_replace array forms: parallel replace/offset/length, exhausted defaults
    r#"echo json_encode([substr_replace(['a' => 'abc', 'b' => 'defgh', 5], ['X', 'YY'], [1, -2], [0]), substr_replace('abc', ['Q', 'R'], 1, 1), substr_replace(['abc', 'de'], ['1'], 0, [-1, null])]); try { substr_replace('abc', 'x', 1, [1]); } catch (TypeError $e) { echo $e->getMessage(); }"#,
    // json scanner errors (CTRL_CHAR at EOF/control byte, UTF16 lone surrogate);
    // JSON_THROW_ON_ERROR: exception code = error, global error state untouched
    r#"foreach (['"x', "[\"a\x1f", '"\ud800A"', '["\udc00"', '"a\u00', '[1,]'] as $s) { json_decode($s); echo json_last_error(), json_last_error_msg(), var_export(json_validate($s), true), json_last_error(), '|'; } try { json_decode('"x', flags: JSON_THROW_ON_ERROR); } catch (JsonException $e) { echo $e->getCode(), json_last_error(); } try { json_encode(NAN, JSON_THROW_ON_ERROR); } catch (JsonException $e) { echo $e->getCode(), json_last_error(); }"#,
    // BP_VAR_IS down nullsafe chains; isset/empty($this) outside object context
    r#"echo $u?->a ?? 'n', $u?->a->b ?? 'n', $u->a['k']->c ?? 'n'; var_dump(isset($u?->a), empty($u?->a)); function q() { return isset($this); } class A { static function s() { return [isset($this), empty($this)]; } function i() { return isset($this); } } var_dump(q(), A::s(), (new A)->i(), (static fn() => isset($this))());"#,
    // UnhandledMatchError is catchable as itself
    r#"try { echo match ('x') { 1 => 'a' }; } catch (UnhandledMatchError $e) { echo get_class($e), $e->getMessage(); }"#,
    // foreach rewinds a generator: closed/advanced ones throw; a caught exception frees inner iterators
    r#"function g() { yield 1; yield 2; } $x = g(); foreach ($x as $v) echo $v; try { foreach ($x as $v) echo $v; } catch (Exception $e) { echo $e->getMessage(); } $x = g(); $x->next(); try { foreach ($x as $v) echo $v; } catch (Exception $e) { echo $e->getMessage(); } foreach ([1, 2] as $a) { try { foreach (g() as $b) throw new Exception; } catch (Exception $e) { echo 'c'; } echo $a; }"#,
    // __CLASS__/__METHOD__/closure names inside trait methods (DIVERGENCES §3.36)
    r#"trait T { function t() { return __CLASS__ . '|' . __TRAIT__ . '|' . __METHOD__ . '|' . self::class; } static function s() { return fn() => __CLASS__ . '|' . __METHOD__; } } class C { use T; } class D extends C {} enum U { use T; case Q; } echo (new C)->t(), ' ', (new D)->t(), ' ', U::Q->t(), ' ', (C::s())();"#,
    // SplMinHeap/SplMaxHeap/user SplHeap: spl_heap.c order incl. ties, destructive iteration
    r#"$h = new SplMinHeap; foreach ([5, 1, 3, 1, 9, 0, 3] as $x) $h->insert($x); echo count($h), $h->top(); foreach ($h as $k => $x) echo " $k:$x"; $m = new SplMaxHeap; foreach (['b', 'a', 'c'] as $x) $m->insert($x); echo $m->extract(), count($m); class ByLen extends SplHeap { protected function compare($a, $b): int { return strlen($a) - strlen($b); } } $l = new ByLen; foreach (['aa', 'b', 'cccc', 'dd', 'e', 'ff'] as $x) $l->insert($x); foreach ($l as $x) echo $x, ','; try { $l->top(); } catch (RuntimeException $e) { echo $e->getMessage(); }"#,
    // Zend interface-table order: parent's, declared, then each declared one's table reversed
    r#"interface A {} interface B {} interface C extends A {} interface J extends B, A {} interface K extends C, B {} interface L extends K {} class X1 implements J {} class X2 implements K {} class X3 implements B, C {} class X5 implements L, A {} class D extends X1 implements Countable { function count(): int { return 0; } } foreach (['K', 'L', 'X1', 'X2', 'X3', 'X5', 'D'] as $c) echo $c, ':', implode(',', class_implements($c)), '/', implode(',', (new ReflectionClass($c))->getInterfaceNames()), ' ';"#,
    // LimitIterator (seek rules + messages), InfiniteIterator, NoRewindIterator, ParentIterator, RecursiveCallbackFilterIterator
    r#"$a = new ArrayIterator(range(1, 10)); echo json_encode(iterator_to_array(new LimitIterator($a, 2, 3), false)); $l = new LimitIterator(new ArrayIterator(['a' => 1, 'b' => 2, 'c' => 3]), 1, 2); foreach ($l as $k => $v) echo "$k=$v@", $l->getPosition(); try { $l->seek(0); } catch (OutOfBoundsException $e) { echo $e->getMessage(); } try { $l->seek(3); } catch (OutOfBoundsException $e) { echo $e->getMessage(); } echo json_encode(iterator_to_array(new LimitIterator(new InfiniteIterator(new ArrayIterator(['x', 'y'])), 0, 5), false)); $ai = new ArrayIterator([1, 2, 3]); $ai->next(); echo json_encode(iterator_to_array(new NoRewindIterator($ai), false)); foreach (new RecursiveIteratorIterator(new ParentIterator(new RecursiveArrayIterator([1, [2, [3]], 4])), RecursiveIteratorIterator::SELF_FIRST) as $k => $v) echo $k, json_encode($v); foreach (new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(new RecursiveArrayIterator(['a' => 1, 'b' => ['c' => 2, 'd' => 3]]), fn($v, $k, $it) => $it->hasChildren() || $v % 2)) as $k => $v) echo "$k=$v";"#,
    // CachingIterator: one-ahead fetch, hasNext, CALL_TOSTRING snapshot, FULL_CACHE, flag errors
    r#"$c = new CachingIterator(new ArrayIterator(['a' => 1, 'b' => 2])); foreach ($c as $k => $v) echo $k, $v, (int) $c->hasNext(), (string) $c; $f = new CachingIterator(new ArrayIterator(['x', 'y']), CachingIterator::FULL_CACHE); foreach ($f as $v) {} echo json_encode($f->getCache()), count($f), $f[1]; try { echo (string) $f; } catch (BadMethodCallException $e) { echo $e->getMessage(); } try { new CachingIterator(new ArrayIterator([]), 3); } catch (ValueError $e) { echo $e->getMessage(); } try { $c->setFlags(0); } catch (InvalidArgumentException $e) { echo $e->getMessage(); }"#,
    // date objects: get_properties_for view (json, (array), var_dump, print_r) and __serialize round trip
    r#"class MyDT extends DateTime { public $extra = 1; private $priv = 2; } $m = new MyDT('2001-01-01 10:00:00.5', new DateTimeZone('Europe/Rome')); $d = new DateTimeImmutable('@86400'); echo json_encode([$m, $d, new DateTimeZone('Europe/Rome')]), json_encode((array) $d), str_replace("\0", '~', serialize($m)), serialize(new DateTimeZone('UTC')); $u = unserialize(serialize($m)); var_dump($u == $m, $u->format('c u'), $u); print_r($d); try { unserialize('O:8:"DateTime":1:{s:4:"date";i:5;}'); } catch (Error $e) { echo $e->getMessage(); }"#,
    // print_r honours __debugInfo; mangled debug keys show their visibility; __serialize keeps its key order
    r#"class Dbg { private $x = 1; public function __debugInfo() { return ['shown' => 2, "\0*\0prot" => 3, "\0Dbg\0priv" => [4]]; } } print_r(new Dbg); var_dump(new Dbg); class P { public $a = 1; public $b = 2; function __serialize(): array { return ['b' => 3, 'a' => 4]; } function __unserialize(array $d): void {} } echo serialize(new P);"#,
    // DateInterval: f (float, µs borrow incl. across a DST gap), from_string, %f/%F, malformed-spec exception
    r#"var_dump(new DateInterval('P1Y2DT3S')); foreach ([['2020-01-01 00:00:00.75', '2020-01-01 00:00:01.25'], ['2020-01-01 00:00:01.25', '2020-01-01 00:00:00.75'], ['2024-03-31 01:59:59.9', '2024-03-31 03:00:00.1']] as [$x, $y]) foreach ([null, new DateTimeZone('Europe/Berlin')] as $z) { $i = (new DateTime($x, $z))->diff(new DateTime($y, $z)); echo $i->format('%R%h:%i:%s.%F %f|'), var_export($i->f, true), $i->days; } try { new DateInterval('PT1.5S'); } catch (Exception $e) { echo get_class($e), $e->getMessage(); }"#,
    // /x keeps whitespace and # inside a class literal (Blade @foreach scan)
    r#"preg_match_all('/\B@(\w+)([ \t]*)(\( ( [\S\s]*? ) \))?/x', "@foreach (\$a as \$b) @if(\$c)", $m); echo json_encode($m); preg_match_all('/[# ]+/x', 'a #b', $m); echo json_encode($m);"#,
    // named groups + numbered/relative subroutine calls (Blade component tags)
    r#"var_dump(preg_match('/(?<n>a)(\((?:(?>[^()]+)|(?-1))*\))(x)?/', 'a(b(c)d)', $m)); echo json_encode($m); var_dump(preg_match('/(?<n>a)(\((?:[^()]|(?2))*\))/', 'a(())', $m)); echo json_encode($m);"#,
    // weighted levenshtein (insertion / replacement / deletion costs)
    r#"echo levenshtein('ab', 'b', 2, 3, 4), levenshtein('b', 'ab', 2, 3, 4), levenshtein('kitten', 'sitting', 1, 5, 2), levenshtein('', 'abc', 7), levenshtein('abc', ''), levenshtein('a', 'b', 2, 3, 4);"#,
    // named arguments: func_num_args counts up to the highest bound slot, not named extras in ...$rest
    r#"function f($a = 1, $b = 0, ...$r) { return func_num_args() . json_encode(func_get_args()) . json_encode($r) . '|'; } echo f(b: 2), f(a: 5), f(), f(1, 2, 3, x: 4), f(r: 1), f(1, q: 9); function g($a = 1, $b = 0) { return func_num_args() . json_encode(func_get_args()) . '|'; } echo g(b: 2), g(a: 5), g(1, b: 3); class K { function __construct($a = 1, $b = 2) { echo func_num_args(); } static function s($a = 1, $b = 2) { echo func_num_args(); } } new K(a: 0); K::s(b: 0); K::s(a: 0);"#,
    // malformed pattern headers warn like php_pcre.c (empty, delimiter, unknown/NUL modifier incl. the removed /e)
    r#"foreach (['', '  ', "/x/\0", '/abc', '(a(b)c', '(a(b)c))', '/a\/', '/x/i m', '{x}iJS', '#x#e', '/x/k', 'abc', '/a/b/', '[a[b]]'] as $p) { error_clear_last(); var_dump(@preg_match($p, 'x'), error_get_last()['message'] ?? null); } var_dump(@preg_replace('/x/e', '', 'x'), error_get_last()['message'], @preg_split('/x/q', 'axb'), @preg_grep('/x', ['x']), @preg_match_all('/x/z', 'x'), preg_last_error(), PHP_OS === PHP_OS_FAMILY);"#,
    // writes through __get: &__get lands in the returned reference (incl. compound ops), a by-value scalar faults
    r#"class RR { private $d = ['arr' => ['s' => 'a', 'n' => [5]]]; public function &__get($n) { echo "get $n,"; return $this->d[$n]; } function dump() { echo json_encode($this->d); } } $r = new RR; $r->arr['a']['b'] = 1; $r->arr[] = 2; $r->arr['s'] .= 'x'; $r->arr['n'][0] += 2; $r->arr['n'][0]++; $r->new['k'] = 3; $r->dump(); class P { public function __get($n) { return 42; } } try { @$p = new P; @$p->arr['k'] = 1; } catch (Error $e) { echo $e->getMessage(); }"#,
    // ReflectionFunction on a builtin's first-class callable; anonymous class names use the parent / first interface
    r#"$r = new ReflectionFunction(strlen(...)); var_dump($r->getName(), $r->isInternal()); interface I {} class B {} foreach ([new class extends B implements I {}, new class implements I, Countable { function count(): int { return 0; } }, new class {}] as $o) var_dump(strstr(get_class($o), "\0", true), (new ReflectionClass($o))->isAnonymous());"#,
    // round(): PHP 8.4 edge-case algorithm (0.285 -> 0.29), PHP_ROUND_* modes, RoundingMode enum, bad mode
    r#"foreach ([[2.5, 0, PHP_ROUND_HALF_EVEN], [3.5, 0, PHP_ROUND_HALF_ODD], [2.5, 0, PHP_ROUND_HALF_DOWN], [1.955, 2, 1], [0.285, 2, 1], [1.005, 2, 1], [1234567.891, -3, 1], [0.49999999999999994, 0, 1], [-0.4, 0, 1], [1.23456789, 30, 1]] as [$v, $p, $m]) echo var_export(round($v, $p, $m), true), ' '; echo var_export(round(15, -1), true), var_export(round(-7), true); try { round(1.5, 0, 9); } catch (ValueError $e) { echo $e->getMessage(); } foreach (RoundingMode::cases() as $c) echo ' ', $c->name, round(-1.25, 1, $c), round(2.5, 0, $c);"#,
    // shortest float repr breaks exact ties half-even like dtoa (1e15 + 0.3 is ...0.25 -> "...0.2")
    r#"foreach ([1e15 + 0.3, 0.1 + 0.2, 1 / 3, 5e-324, 2.5e-7, 123456789.125, 9007199254740993.0, 4.35, 1e23, 2 ** 0.5, -1e15 - 0.3] as $f) { var_dump($f); echo json_encode($f), serialize($f), var_export($f, true); }"#,
    // date_parse: noon/midnight/today/tomorrow/yesterday reset any earlier time (timelib UNHAVE_TIME)
    r#"foreach (['yesterday noon', 'noon yesterday', '14:00 yesterday', 'yesterday 14:00', '10:00 noon', '14:30 today', '14:30 tomorrow', 'tomorrow 14:30', 'noon +1 day'] as $s) { $r = date_parse($s); echo json_encode([$r['hour'], $r['minute'], $r['error_count'], $r['relative']['day'] ?? null]); }"#,
    // ArrayIterator/ArrayObject sort family, seek, exchangeArray, iterator class; SplFixedArray bounds
    r#"$a = new ArrayIterator(['b' => 2, 'a' => 1, 'c' => 10, 'x' => 'img12', 'y' => 'IMG10']); var_dump($a->asort(), $a->ksort(SORT_STRING), $a->uasort(fn($x, $y) => strcmp($y, $x)), $a->uksort('strcmp'), $a->natsort(), $a->natcasesort()); echo json_encode($a->getArrayCopy()); $a->seek(2); echo $a->key(), $a->current(); try { $a->seek(9); } catch (Exception $e) { echo get_class($e), $e->getMessage(); } $o = new ArrayObject([3, 1, 2]); var_dump($o->exchangeArray(['z' => 1]), $o->getIteratorClass(), new ArrayObject([1])); $o->setIteratorClass('RecursiveArrayIterator'); echo get_class($o->getIterator()); try { $o->setIteratorClass('stdClass'); } catch (TypeError $e) { echo $e->getMessage(); } $f = new SplFixedArray(2); try { $f[5] = 1; } catch (Exception $e) { echo get_class($e); } var_dump($a instanceof SeekableIterator);"#,
    // MultipleIterator: NEED_ALL/NEED_ANY, numeric/assoc keys, duplicate info, invalid sub-iterator errors
    r#"$a = new ArrayIterator([1, 2, 3]); $b = new ArrayIterator(['x', 'y']); $m = new MultipleIterator(); $m->attachIterator($a); $m->attachIterator($b); foreach ($m as $k => $v) echo json_encode([$k, $v]); $m = new MultipleIterator(MultipleIterator::MIT_NEED_ANY | MultipleIterator::MIT_KEYS_ASSOC); $m->attachIterator($a, 'num'); $m->attachIterator($b, 'let'); foreach ($m as $k => $v) echo json_encode([$k, $v]); try { $m->attachIterator(new ArrayIterator([]), 'num'); } catch (Exception $e) { echo $e->getMessage(); } $m->attachIterator(new ArrayIterator([7])); try { $m->rewind(); $m->current(); } catch (Exception $e) { echo $e->getMessage(); } $m->detachIterator($a); echo $m->countIterators(); $m2 = new MultipleIterator(); var_dump($m2->valid()); $m2->attachIterator(new ArrayIterator([])); try { $m2->key(); } catch (Exception $e) { echo get_class($e), $e->getMessage(); }"#,
    // JSON_BIGINT_AS_STRING keeps overflowing integers as digit strings
    r#"var_dump(json_decode('12345678901234567890', false, 512, JSON_BIGINT_AS_STRING), json_decode('[-99999999999999999999, 1.5e30, 9223372036854775807, 9223372036854775808]', true, 512, JSON_BIGINT_AS_STRING), json_decode('99999999999999999999'));"#,
    // enums serialize as E:"Class:Case" (repeats as r:) and unserialize to the case singleton; bad cases fail the call
    r#"enum S: int { case A = 1; case B = 2; } enum U { case X; } $o = new stdClass; $s = serialize([S::A, S::A, $o, $o, U::X, S::B]); echo $s; $u = unserialize($s); var_dump($u[0] === S::A, $u[1] === $u[0], $u[4] === U::X, $u[2] === $u[3]); foreach (['E:3:"S:C";', 'E:4:"Q:AB";', 'E:2:"SA";', 'a:2:{i:0;E:3:"S:C";i:1;E:3:"S:A";}'] as $e) { var_dump(@unserialize($e)); }"#,
    // anonymous classes refuse serialization like internal non-serializable classes
    r#"class B {} foreach ([new class {}, new class extends B {}, [1, new class implements Countable { function count(): int { return 0; } }]] as $v) { try { serialize($v); } catch (Exception $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }"#,
    // Generator::throw: raised at the suspended yield (catch/finally inside run first), primes a fresh one, rethrows when done
    r#"function g() { try { yield 1; yield 2; } catch (LogicException $e) { echo 'L:', $e->getMessage(); yield 'recovered'; } finally { echo 'finally'; } } $x = g(); var_dump($x->throw(new LogicException('a'))); $x->next(); var_dump($x->valid()); $x = g(); try { $x->throw(new RuntimeException('r')); } catch (RuntimeException $e) { echo 'out:', $e->getMessage(); } var_dump($x->valid()); $x = g(); foreach ($x as $v) {} try { $x->throw(new Exception('done')); } catch (Exception $e) { echo 'after:', $e->getMessage(); } try { g()->throw('str'); } catch (TypeError $e) { echo $e->getMessage(); } $g = (function () { yield 1; })(); var_dump(is_callable($g, false, $n), $n, is_callable(WeakReference::create($g), false, $n2), $n2);"#,
    // entity decoding: &apos; outside HTML401, numeric '/" only under their quote flag, specials-only numerics in htmlspecialchars_decode, per-doctype code point validity
    r#"$s = "&apos;|&#039;|&#39;|&#x27;|&quot;|&#34;|&#x22;|&amp;apos;|&#38;&#60;&#x3e;&#65;"; foreach ([ENT_QUOTES | ENT_SUBSTITUTE, ENT_QUOTES | ENT_HTML5, ENT_QUOTES | ENT_XML1, ENT_QUOTES | ENT_XHTML, ENT_COMPAT | ENT_HTML5, ENT_NOQUOTES | ENT_XML1, ENT_HTML5, ENT_COMPAT, ENT_NOQUOTES] as $f) { echo html_entity_decode($s, $f), htmlspecialchars_decode($s, $f), ' '; foreach ([0, 1, 9, 13, 31, 127, 128, 160, 0xD800, 0xFDD0, 0xFFFE, 0x10FFFF, 0x110000] as $c) { echo html_entity_decode("&#$c;", $f) === "&#$c;" ? 'K' : 'D'; } echo "\n"; }"#,
    // builtin arity errors are ArgumentCountError (zend_wrong_parameters_count_error), direct and dynamic calls
    r#"try { strlen(); } catch (Throwable $e) { echo get_class($e), $e->getMessage(); } try { str_repeat('a'); } catch (Throwable $e) { echo get_class($e), $e->getMessage(); } try { abs(); } catch (Throwable $e) { echo get_class($e), $e->getMessage(); } foreach (['var_dump', 'array_map', 'base64_encode', 'date', 'implode', 'in_array', 'get_object_vars', 'constant'] as $f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }"#,
    // preg_replace_callback: $flags (offset capture / unmatched-as-null), array patterns and subjects, callback_array counts
    r#"echo preg_replace_callback_array(['/\d+/' => fn($m) => $m[0] * 2, '/[aeiou]/' => fn($m) => strtoupper($m[0])], 'abc 12 def 5', -1, $count), $count; var_dump(preg_replace_callback('/(?<w>\w+)@(\w+)?/', fn($m) => json_encode($m), 'x a@b c@ y', -1, $c, PREG_UNMATCHED_AS_NULL | PREG_OFFSET_CAPTURE), $c, preg_replace_callback('/a/', fn($m) => 'X', ['k' => 'a', 'ba'], -1, $c1), $c1, preg_replace_callback(['/a/', '/X/'], fn($m) => $m[0] === 'a' ? 'X' : 'W', 'aXa', -1, $c3), $c3);"#,
    // preg_filter: only matched subjects survive (null for an unmatched string), counts summed
    r#"var_dump(preg_filter('/\d/', '#', ['a1', 'b', 'c2'], -1, $c), $c, preg_filter(['/a/', '/b/'], ['1', '2'], ['ab', 'cc', 'k' => 'b'], 1, $c2), $c2, preg_filter('/z/', 'y', 'abc', -1, $c3), $c3, preg_filter('/a/', 'Z', 'abc'));"#,
    // chop is rtrim; fsync/fdatasync sync plain files, refuse memory streams with a warning
    r#"$p = tempnam(sys_get_temp_dir(), 'fs'); $f = fopen($p, 'w'); fwrite($f, 'x'); $m = fopen('php://memory', 'w+'); var_dump(chop("ab  \n"), chop('xxa', 'a'), fsync($f), fdatasync($f), @fsync($m), error_get_last()['message'], @fdatasync($m)); fclose($f); unlink($p); try { fsync($f); } catch (TypeError $e) { echo $e->getMessage(); }"#,
    // hash_pbkdf2 / hash_hkdf (hex, raw, odd lengths, errors), iterator_apply, get_mangled_object_vars, prelude arity wording
    r#"foreach (['sha256', 'MD5', 'sha1'] as $a) { echo hash_pbkdf2($a, 'pw', 'salt', 3), ' ', bin2hex(hash_pbkdf2($a, 'pw', 'salt', 2, 70, true)), ' ', hash_pbkdf2($a, 'pw', 's', 1, 7), ' ', bin2hex(hash_hkdf($a, 'key')), ' ', bin2hex(hash_hkdf($a, 'key', 100, 'info', 'salt')), "\n"; } foreach ([fn() => hash_pbkdf2('crc32', 'a', 'b', 1), fn() => hash_pbkdf2('md5', 'a', 'b', 0), fn() => hash_pbkdf2('md5', 'a', 'b', 1, -1), fn() => hash_hkdf('md5', ''), fn() => hash_hkdf('md5', 'k', 5000), fn() => hash_pbkdf2(), fn() => iterator_apply(5, 'f'), fn() => iterator_apply(new ArrayIterator([1]), fn() => 1, ['k' => 1])] as $f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $it = new ArrayIterator([1, 2, 3, 4]); var_dump(iterator_apply($it, function ($x) { echo $x->current(); return $x->current() < 3; }, [$it]), iterator_apply(new ArrayObject([1, 2]), fn() => true)); class A { private $a = 1; protected $b = 2; public $c = 3; } $o = new A; @$o->d = 4; $ao = new ArrayObject([1]); @$ao->dyn = 5; var_dump(array_map('bin2hex', array_keys(get_mangled_object_vars($o))), get_mangled_object_vars($ao), get_mangled_object_vars(new ArrayIterator([1])));"#,
    // string keys of a spread / call_user_func_array bind by name for closures, functions, methods and table builtins
    r#"function h($x) { return $x; } class K { function m($q) { return $q * 2; } static function s($q) { return $q; } } $f = fn() => 1; $c = function ($a, $b = 2, ...$r) { return json_encode([$a, $b, $r]); }; $a = ['k' => 1]; foreach ([$f, 'h', [new K, 'm'], 'K::s'] as $x) { try { $x(...$a); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { call_user_func_array($x, $a); } catch (Error $e) { echo $e->getMessage(), "\n"; } } echo $c(...['b' => 5, 'a' => 1, 'z' => 9]), call_user_func_array($c, [7, 'z' => 1]), call_user_func_array('h', ['x' => 3]), call_user_func_array('str_pad', ['string' => 'a', 'length' => 3, 'pad_string' => '-']), call_user_func_array([new K, 'm'], ['q' => 4]), call_user_func_array('K::s', ['q' => 5]), [new K, 'm'](...['q' => 1]), "\n"; try { call_user_func_array($c, ['b' => 1]); } catch (ArgumentCountError $e) { echo preg_replace('/\{closure:.*?\}/', '{closure}', $e->getMessage()); }"#,
    // gettimeofday: shape, and minuteswest/dsttime from the default timezone
    r#"$g = gettimeofday(); var_dump(array_keys($g), array_map('gettype', $g), $g['usec'] < 1000000, is_float(gettimeofday(true))); foreach (['UTC', 'Europe/Zurich', 'America/New_York', 'Asia/Kolkata'] as $tz) { date_default_timezone_set($tz); $g = gettimeofday(); echo $tz, ' ', $g['minuteswest'], ' ', $g['dsttime'], "\n"; }"#,
    // fnmatch (glibc rules): brackets, classes, escapes, unterminated [, flags; plus a seeded random sweep
    r#"foreach ([['[ab', '[ab', 0], ['[]]', ']', 0], ['[!]]', 'a', 0], ['[a-]', '-', 0], ['\*', '*', 0], ['a\\', 'a\\', 0], ['[[:alpha:]]', 'x', 0], ['[[:foo:]]', 'f', 0], ['[-A-[:digit:]', '-', 5], ['*.txt', 'x.TXT', FNM_CASEFOLD], ['*', '.x', FNM_PERIOD], ['a/*', 'a/.b', FNM_PATHNAME | FNM_PERIOD], ['a*c', 'a/c', FNM_PATHNAME], ['\*', '\x', FNM_NOESCAPE]] as [$p, $s, $f]) { echo (int) fnmatch($p, $s, $f); } mt_srand(3); $pc = ['*', '?', '[', ']', '!', '-', 'a', 'A', '.', '/', '\\', '[:digit:]', '1']; $o = ''; for ($i = 0; $i < 20000; $i++) { $p = $s = ''; for ($j = mt_rand(0, 6); $j > 0; $j--) $p .= $pc[mt_rand(0, 12)]; for ($j = mt_rand(0, 5); $j > 0; $j--) $s .= $pc[mt_rand(5, 10)]; $o .= (int) fnmatch($p, $s, [0, 1, 2, 4, 16, 5, 7, 23][mt_rand(0, 7)]); } echo md5($o);"#,
    // get_included_files / get_required_files: load order, each path once (main script absent under -r)
    r#"$d = sys_get_temp_dir() . '/gif' . getmypid(); @mkdir($d); file_put_contents("$d/b.php", '<?php echo "b";'); file_put_contents("$d/c.php", '<?php include __DIR__ . "/b.php";'); include "$d/c.php"; include_once "$d/b.php"; require "$d/b.php"; $r = realpath($d); echo json_encode(array_map(fn($f) => str_replace($r, 'D', $f), get_included_files())), (int) (get_required_files() === get_included_files()); unlink("$d/b.php"); unlink("$d/c.php"); rmdir($d);"#,
    // an invalid callback to call_user_func(_array) is zpp's TypeError with zend_is_callable's reason
    r#"class A { function m() {} private static function p() {} } foreach (['nope', ['A', 'nope'], ['Nope', 'x'], 5, 'A::nope', [new A, 'zz'], ['A', 'p'], [1, 2], 'Nope::x', [1], new A] as $c) { try { call_user_func($c); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } try { call_user_func_array($c, []); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } try { call_user_func(function () { throw new Error('inner'); }); } catch (Error $e) { echo get_class($e), $e->getMessage(); }"#,
    // forward_static_call(_array): LSB forwarded to static methods of an ancestor of the called class
    r#"class A { public static function test($x = 0, $y = 0) { echo static::class, " $x $y\n"; return $x + $y; } } class B extends A { public static function run() { var_dump(forward_static_call(['A', 'test'], 1, 2), forward_static_call('A::test', 3), forward_static_call_array(['A', 'test'], [4, 'y' => 5]), forward_static_call([new A, 'test'], 6), forward_static_call(fn($a) => $a * 2, 7), forward_static_call('strtoupper', 'x')); call_user_func(['A', 'test'], 9); } } class C extends B {} C::run(); try { forward_static_call(['A', 'test']); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } try { forward_static_call('nope'); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } (function () { forward_static_call(['A', 'test']); })->bindTo(null, 'B')();"#,
    // ini_parse_quantity: prefixes, legacy octal, multipliers, overflow and every warning shape; seeded sweep
    r#"set_error_handler(function ($no, $msg) { echo "W:$msg\n"; return true; }); $l = ['', '0', '-1', '+5', '1k', ' 4 k ', '1kb', '0x1A', '0o17', '0b101', '0b', '0xg', '0b-1', '017', '09', '0z', 'abc', '-', '-0x10', '9223372036854775808', '-9223372036854775808', '-9223372036854775809', '99999999999999999999', '8589934592g', '-8589934592g', "1\x00k", '12abc k', str_repeat('9', 70) . 'q', '1e3']; mt_srand(5); $al = ['0', '1', '7', '9', 'a', 'f', 'x', 'o', 'b', 'k', 'M', 'g', ' ', '-', '+', 'z', "\n"]; $o = ''; for ($i = 0; $i < 3000; $i++) { $s = ''; for ($j = mt_rand(1, 6); $j > 0; $j--) $s .= $al[mt_rand(0, 16)]; ob_start(); $v = ini_parse_quantity($s); $o .= $v . ob_get_clean(); } foreach ($l as $s) { echo json_encode($s), ' => ', ini_parse_quantity($s), "\n"; } echo md5($o);"#,
    // callback-taking builtins validate the callback up front (zpp), after the $array argument
    r#"$a = [3, 1]; $e = []; $t = [fn() => array_map('nope', []), fn() => array_filter([], 'nope'), fn() => array_filter(5, 'nope'), fn() => array_reduce([], 'nope'), fn() => usort($e, 'nope'), fn() => uasort($a, 'nope'), fn() => uksort($a, [1, 2]), fn() => array_walk($e, 'nope'), fn() => array_walk_recursive($a, 'nope'), fn() => register_shutdown_function('nope'), fn() => array_map(5, [1]), fn() => array_filter([1], ['A', 'b']), fn() => usort($u, 'nope'), fn() => usort($a, ['parent', 'x'])]; foreach ($t as $f) { try { $f(); echo "ok\n"; } catch (Throwable $x) { echo get_class($x), ': ', $x->getMessage(), "\n"; } }"#,
    // self/parent/static callables resolve against the caller (forwarding LSB and $this), deprecated once per accepting call
    r#"set_error_handler(function ($n, $m) { echo "[$m]"; return true; }); class P { static function who() { return static::class; } function inst() { return isset($this) ? get_class($this) : 'none'; } static function pc($a, $b) { return $a <=> $b; } } class K extends P { static function s() { return 'K::s'; } static function cmp($a, $b) { return $b <=> $a; } function run() { echo call_user_func(['self', 's']), call_user_func('parent::who'), call_user_func_array(['static', 'who'], []), call_user_func(['parent', 'inst']), implode(',', array_map('self::s', [1, 2])); $a = [1, 3, 2]; usort($a, ['self', 'cmp']); echo implode($a); usort($a, ['parent', 'pc']); echo implode($a), "\n"; } } class Q extends K {} (new Q)->run(); try { call_user_func(['self', 's']); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(); }"#,
    // parse_ini_string: sections, offsets, quoting/escapes, bools, constants and |&^~! expressions, ${VAR:-fallback}, all scanner modes, syntax-error warnings
    r#"$cases = ["a = 1\nb = hello world  ; comment\nc = \"quoted ; not comment\"\nd = 'single \\n'\n", "t1 = true\nt2 = On\nf4 = none\nn = null\nnum = 42\nflt = 1.5\nneg = -3\nhex = 0x1A\nsp = -2 \n", "[sec1]\nx = 1\n[ spaced name ]\nz=3\n[sec1]\ny=2\n", "arr[] = a\narr[] = b\nm[k] = v\nm[\"q\"] = w\n5 = five\n007 = bond\n", "e = E_ALL & ~E_NOTICE\np = (1|2)\nunk = SOMETHING_UNDEFINED\nx = 5 | 8\nneg = ~0\nnot = !1\n", "q = \"a\\\"b\"\nr = \"back\\\\slash\"\ns = \"multi\nline\"\nt = \"x\" y \"z\"\nu = foo\"bar\"\n", "bare\nk=\n  indented = 1\n;comment\n", 'v = ${PHPR_INI_NOPE:-def}' . "\n" . 'w = "${PHPR_INI_NOPE:-E_ALL}/x"' . "\n", "a = b = c\n", "[sec]\nx[ = 1\n", "q = \"unterminated\n", "x = 'it''s'\ny = ''\nz = a\$\n", "v = . ;'", "v = ;x", "b = ((0.5;}", "x = {\ny = a{b\nz = [1]\n", "v = a\$\\"]; foreach ($cases as $c) { foreach ([[false, 0], [true, 0], [false, 1], [true, 2]] as [$ps, $m]) { echo serialize(@parse_ini_string($c, $ps, $m)), error_get_last()['message'] ?? '', "\n"; error_clear_last(); } } mt_srand(21); $fr = ['a', 'k', ' ', "\t", "\n", '=', ' = ', ';', '[', ']', '"', "'", '$', '{', '}', 'E_ALL', 'true', 'null', '1', '-2', '0.5', '010', '|', '&', '~', '!', '(', ')', '\\', "\r\n", 'k[]', "\nv = ", "\n[s]\n", ':']; $o = ''; for ($i = 0; $i < 1500; $i++) { $s = ''; for ($j = mt_rand(1, 10); $j > 0; $j--) $s .= $fr[mt_rand(0, count($fr) - 1)]; foreach ([[false, 0], [true, 1], [false, 2]] as [$ps, $m]) { $o .= serialize(@parse_ini_string($s, $ps, $m)) . (error_get_last()['message'] ?? ''); error_clear_last(); } } echo md5($o);"#,
    // setISODate (week overflow, day 0/9, both classes) and the date_* wrappers
    r#"date_default_timezone_set('Europe/Zurich'); foreach ([[2024, 1, 1], [2026, 53, 7], [2020, 53, 5], [2019, 52, 7], [2027, 0, 1], [2024, 60, 9], [1999, 1, 0], [2026, -2, 1]] as [$y, $w, $d]) { echo (new DateTime('2001-02-03 04:05:06'))->setISODate($y, $w, $d)->format('Y-m-d H:i:s o W N'), ' ', (new DateTimeImmutable('2001-02-03 04:05:06'))->setISODate($y, $w, $d)->format('c'), "\n"; } $o = date_create('2026-07-01 12:00', timezone_open('America/New_York')); var_dump(date_offset_get($o), date_timezone_get($o)->getName(), date_timezone_set($o, new DateTimeZone('Asia/Tokyo'))->format('c'), date_isodate_set($o, 2026, 1)->format('c'), date_get_last_errors());"#,
    // the PHP 8.3 date exception hierarchy and which API throws vs. warns
    r#"foreach (['DateError', 'DateObjectError', 'DateRangeError', 'DateException', 'DateInvalidOperationException', 'DateInvalidTimeZoneException', 'DateMalformedIntervalStringException', 'DateMalformedPeriodStringException', 'DateMalformedStringException'] as $c) { echo $c, ' ', get_parent_class($c), "\n"; } foreach ([fn() => new DateTimeZone('Mars/Base'), fn() => new DateInterval('xx'), fn() => new DateTime('garbage'), fn() => DateInterval::createFromDateString('foo bar'), fn() => (new DateTime('2020-01-01'))->modify('nonsense'), fn() => @new DatePeriod('R2/xx'), fn() => @date_modify(new DateTime('2020-01-01'), 'nonsense'), fn() => @date_interval_create_from_date_string('foo bar'), fn() => DateInterval::createFromDateString('3 days')->d] as $f) { try { var_dump($f()); } catch (Throwable $e) { echo get_class($e), "\n"; } }"#,
    // an exception caught inside a callee does not end the caller's `@` region (only regions it unwinds out of)
    r#"set_error_handler(function ($no, $m) { $m = substr($m, 0, 40); echo (error_reporting() & $no) ? "SHOWN $m\n" : "SILENT $m\n"; return true; }); function thrower() { throw new Exception('x'); } function inner() { try { thrower(); } catch (Exception $e) {} echo $undef1; return 1; } var_dump(@inner()); try { @thrower(); } catch (Exception $e) { echo "caught\n"; } echo $undef2; function deep() { @thrower(); } try { deep(); } catch (Exception $e) {} echo $undef3; var_dump(@(function () { try { throw new Error('e'); } catch (Error $e) {} return $undef4; })(), error_reporting()); $f = new Fiber(function () { echo @$a1; Fiber::suspend(1); echo $a2; try { @thrower(); } catch (Exception $e) {} echo $a3; }); @$f->start(); echo $u5; $f->resume(); var_dump(@date_modify(new DateTime('2020-01-01'), 'nonsense'), error_reporting());"#,
    // #[\NoDiscard] warns only for a discarded result (not (void), used, builtin-invoked, `@`); bare `$var;` never fetches
    r#"set_error_handler(function ($n, $m) { echo "[$m]\n"; return true; }); #[\NoDiscard] function f() { echo "f"; return 1; } #[\NoDiscard("why")] function k() { return 1; } class C { #[\NoDiscard] function m() { return 1; } #[\NoDiscard(message: "m2")] static function s() { return 1; } } f(); k(); (new C)->m(); C::s(); $n = 'f'; $n(); call_user_func('f'); call_user_func_array([new C, 'm'], []); @f(); (void) f(); (void) C::s(); $x = f(); echo f() + 1, "\n"; array_map('f', [1]); $a = [2, 1]; usort($a, fn($x, $y) => f() - 1); for ($i = 0; $i < 1; (void) f(), $i++) {} $o = new C; [$o, 'm'](); $c = 'C::s'; $c(); $cl = #[\NoDiscard] function () { return 1; }; echo @$cl(), "\n"; (void) $cl(); (void) $undef; $undef2; echo "end\n";"#,
    // live precision / serialize_precision: echo, print_r, match errors vs. var_dump/var_export/serialize/json; < -1 is refused
    r#"try { match(0.1+0.2) {}; } catch (\UnhandledMatchError $e) { echo $e->getMessage(), "\n"; } ini_set('serialize_precision', 3); var_export(1/3); var_export(1.0); echo serialize(1/3), json_encode([1/3, 1.0, 100.0, 1e25]), json_encode('0.123456', JSON_NUMERIC_CHECK), "\n"; var_dump(1/3, 2.0, [1e100]); ini_set('serialize_precision', 17); var_dump(0.1); echo json_encode([0.1, 1.0]); var_export(1.0); ini_restore('serialize_precision'); echo json_encode([0.1, 1.0]), "\n"; ini_set('precision', 3); $t = 1/3; echo $t, ' ', 1e15, ' ', 0.1+0.2 == '0.3' ? 'eq' : 'ne', ' ', $t <=> 'x', ' ', print_r([$t], true), "\n"; ini_set('precision', 'abc'); echo $t, "\n"; var_dump(ini_set('precision', '-2'), ini_get('precision')); ini_set('precision', -1); echo 0.1+0.2, "\n"; ini_set('precision', 50); echo 0.1, "\n"; ini_set('precision', 17); echo 0.1, ' ', 1e15, ' ', 123456789012345678.0, "\n"; ini_set('precision', 4); printf("%s %.3f %e %g\n", $t, $t, $t, $t); echo number_format($t, 2), ' ', round($t, 2), ' ', strval($t), ' ', implode(',', [$t]), ' ', (string) M_PI, "\n"; ini_restore('precision'); echo $t, "\n";"#,
    // fpow, strcoll (C locale), getprotoby*/getservby*, get_resource_id, stream_get_transports, the socket_* / ini_alter aliases
    r#"var_dump(fpow(2, 0.5), fpow(-8, 1/3), fpow(0, -1), fpow('3', 2)); try { fpow('x', 1); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } var_dump(strcoll('a', 'b'), strcoll('z', 'a'), strcoll('ab', 'abc'), strcoll('', 'x'), strcoll('a', 'a')); $f = fopen('php://memory', 'r+'); var_dump(is_int(get_resource_id($f)), getprotobyname('tcp'), getprotobyname('UDP'), getprotobynumber(17), getprotobyname('nope'), getservbyname('http', 'tcp'), getservbyname('www', 'tcp'), getservbyport(443, 'tcp'), getservbyname('x', 'tcp'), stream_get_transports()[4], socket_set_blocking($f, true), ini_alter('precision', '10'), ini_get('precision'));"#,
    // Zend ZPP argument counts for builtins, static and dynamic calls (exactly / at least / at most, mt_rand and strtr quirks)
    r#"$v = 1; $c = []; try { strlen(); } catch (ArgumentCountError $e) { echo $e->getMessage(), "\n"; } try { STRLEN($v, $v); } catch (ArgumentCountError $e) { echo $e->getMessage(), "\n"; } try { ini_set('x'); } catch (ArgumentCountError $e) { echo $e->getMessage(), "\n"; } try { substr($v, $v, $v, print("evaluated ")); } catch (ArgumentCountError $e) { echo $e->getMessage(), "\n"; } try { preg_match($v, $v, $m, 0, 0, $v); } catch (ArgumentCountError $e) { echo $e->getMessage(), isset($m) ? ' set' : ' unset', "\n"; } foreach (['ini_get', 'ini_restore', 'socket_get_status', 'stream_set_timeout', 'mt_rand', 'strtr', 'max', 'count', 'implode', 'range'] as $f) { try { $f(); echo "ok $f\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $f($c, $c, $c, $c, $c, $c, $c); echo "ok $f\n"; } catch (Error $e) { echo substr($e->getMessage(), 0, 60), "\n"; } } try { mt_rand(1); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { call_user_func('trim'); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { array_map('strrev', ['a'], ['b']); } catch (Error $e) { echo $e->getMessage(), "\n"; }"#,
    // php://memory|temp report the temp-stream mode; the array_u* comparators are validated before the arrays
    r#"foreach (['php://memory', 'php://temp'] as $u) foreach (['r', 'r+', 'w', 'a', 'x', 'c+'] as $m) { echo $u, ' ', $m, ' ', stream_get_meta_data(fopen($u, $m))['mode'], "\n"; } $c = []; foreach (['array_udiff', 'array_udiff_uassoc', 'array_uintersect_uassoc', 'array_diff_ukey'] as $f) { foreach ([[$c, $c, $c], [$c, $c, 'nofn'], [$c, $c, 'strcmp', 'nofn'], [$c, $c, 'nofn', 'strcmp'], [1, $c, 'strcmp', 'strcmp']] as $a) { try { echo json_encode($f(...$a)), "\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } } }"#,
    // pos(): the current() alias, static, dynamic and as a callback; ZPP count
    r#"$a = [1, 2, 3]; next($a); var_dump(pos($a), POS($a), function_exists('pos'), is_callable('pos')); $f = 'pos'; var_dump($f($a), array_map('pos', [[7], [8]])); try { pos(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"#,
    // deprecated engine constants (folded, constant(), class-constant and default-param reads), get_defined_constants' user part, extra standard constants
    r#"set_error_handler(function ($n, $m) { echo "[$m]\n"; return true; }); echo E_STRICT, "\n"; class A { const X = E_STRICT; } echo A::X, "\n"; function f($a = FILE_TEXT) { return $a; } echo f(), constant('MT_RAND_PHP'), MT_RAND_MT19937, "\n"; define('FIRST', 1); const SECOND = [2]; define('THIRD', 3.5); @define('FIRST', 9); $c = get_defined_constants(true); var_dump($c['user'], $c['Core']['E_ALL'], $c['pcre']['PREG_SPLIT_NO_EMPTY'], array_slice(get_defined_constants(), -3, 3, true)); var_dump(M_1_PI, M_SQRTPI, M_2_SQRTPI, M_LNPI, STREAM_CLIENT_CONNECT, PATHINFO_ALL, STREAM_URL_STAT_QUIET, CONNECTION_NORMAL);"#,
    // MT_RAND_PHP: legacy twist and range scaling (deprecated seeding), rand() swaps a reversed range
    r#"set_error_handler(function ($n, $m) { echo "[$m]\n"; return true; }); mt_srand(3, MT_RAND_PHP); echo mt_rand(1, 1000), ' ', rand(5, 1), ' ', mt_rand(), "\n"; for ($i = 0; $i < 700; $i++) mt_rand(); echo mt_rand(), ' ', mt_rand(0, 99), "\n"; mt_srand(3, 7); echo mt_rand(1, 1000), "\n"; mt_srand(9); echo rand(10, 1), ' ', rand(1, 10), "\n"; try { rand('x', 2); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"#,
    // popen/pclose: read and write modes, exit code / signal, mode validation, pipe metadata (also proc_open's)
    r#"$p = popen('echo hi; echo line2; exit 3', 'r'); var_dump(fgets($p), stream_get_contents($p), feof($p), get_resource_type($p), array_keys(stream_get_meta_data($p)), stream_get_meta_data($p)['stream_type'], pclose($p)); $t = tempnam(sys_get_temp_dir(), 'po'); $w = popen("cat > $t", 'wb'); fwrite($w, 'data'); var_dump(pclose($w), file_get_contents($t)); unlink($t); foreach (['x', 'r+', ''] as $m) { try { var_dump(@popen('true', $m)); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } var_dump(pclose(popen('kill -9 $$', 'r')), pclose(popen('true', 'r'))); try { pclose(1); } catch (Throwable $e) { echo $e->getMessage(), "\n"; } $pr = proc_open('true', [1 => ['pipe', 'w']], $pipes); echo implode(',', array_keys(stream_get_meta_data($pipes[1]))), "\n";"#,
    // stream_supports_lock, stream buffer setters, time_nanosleep/time_sleep_until validation, ob_list_handlers
    r#"$t = tempnam(sys_get_temp_dir(), 'sb'); $f = fopen($t, 'r'); $m = fopen('php://memory', 'r+'); $p = popen('true', 'r'); var_dump(stream_supports_lock($f), stream_supports_lock($m), stream_supports_lock($p), stream_set_write_buffer($f, 0), stream_set_write_buffer($m, 100), set_file_buffer($f, 10), stream_set_read_buffer($f, 0), stream_set_write_buffer($p, 0), time_nanosleep(0, 1000)); pclose($p); unlink($t); foreach ([[-1, 0], [0, 2000000000], [0, -1]] as [$s, $n]) { try { time_nanosleep($s, $n); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } } var_dump(@time_sleep_until(1)); ob_start(); ob_start(fn($b) => $b); $l = ob_list_handlers(); ob_end_clean(); ob_end_clean(); var_dump(count($l), $l[0], ob_list_handlers()); ob_implicit_flush(); fclose($m); try { stream_supports_lock($m); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"#,
    // HTML entities per doctype (HTML5 tables incl. two-code-point entities, XML1 decoding, XHTML apostrophes), get_html_translation_table
    r#"mt_srand(7); $pool = ['a', 'f', 'j', '<', '>', '&', '"', "'", ' ', "\n", "\t", 'é', '€', '∞', '⟨', 'Ā', "\u{20D2}", "\u{338}", '≂', '=', "\u{20E5}", '!', '&amp;', '&lang;', '&langle;', '&NewLine;', '&apos;', '&#039;', '&QUOT;', '&quot;', '&eacute;', '&bogus;', '&fjlig;', '&nvlt;', '&#x1F600;', '&Amacr;', ';', '&']; $fs = []; foreach ([0, 16, 32, 48] as $d) foreach ([0, 2, 3, 11] as $q) $fs[] = $d | $q; $o = ''; for ($i = 0; $i < 2000; $i++) { $s = ''; for ($j = mt_rand(1, 8); $j > 0; $j--) $s .= $pool[mt_rand(0, count($pool) - 1)]; $f = $fs[$i % 16]; $o .= htmlentities($s, $f) . '|' . htmlspecialchars($s, $f) . '|' . html_entity_decode($s, $f) . '|' . htmlspecialchars_decode($s, $f) . '|' . htmlentities($s, $f, null, false) . "\n"; } echo md5($o), "\n"; foreach ($fs as $f) foreach ([0, 1] as $t) echo count(get_html_translation_table($t, $f)), ':', md5(serialize(get_html_translation_table($t, $f))), ' '; echo json_encode(get_html_translation_table()), htmlentities("<\u{20D2}fj!\n", ENT_HTML5);"#,
    // createFromFormat / date_parse_from_format: timelib per-specifier errors, abbreviations, zones
    r#"date_default_timezone_set('America/New_York'); foreach ([['!Y-m-d','2024-03-0x'],['!Y-m-d','2024-03'],['!H:i:s','25:61:61'],['!h:i A','13:00 PM'],['!g a','3 p.m.'],['!D Y-m-d','Fri 2024-03-05'],['!F Y','Sept 2024'],['!Y z','2024 59'],['!Y-m-d T','2024-07-05 CEST'],['!Y-m-d e','2024-07-05 europe/berlin'],['!Y-m-d H:i P','2024-03-05 10:00 Z'],['!Y-m-d O','2024-03-05 GMT+2'],['!Y-m-d+','2024-03-05 xyz'],['!#Y#m#d','/2024;03:05'],['U.u','1700000000.5'],['!Y-m-d H:i','2024-03-10 02:30'],['!Y-m-d','2023-02-29']] as [$f, $v]) { $d = DateTime::createFromFormat($f, $v); echo $d ? $d->format('c T e u') : 'false', json_encode(DateTime::getLastErrors()), json_encode(date_parse_from_format($f, $v)), "\n"; }"#,
    // timezone_name_from_abbr (name, offset preference, fallback map) and the abbreviation list
    r#"foreach ([['CET'],['cet',3600],['EST',36000],['',3600,0],['',7200,1],['',19800,0],['',12345,0],['gmt'],['xyz'],['a']] as $a) { var_dump(timezone_name_from_abbr(...$a)); } $l = timezone_abbreviations_list(); echo count($l), json_encode($l['cest']), json_encode($l['z']), "\n";"#,
    // date_sun_info / date_sunrise / date_sunset (timelib astro.c), polar day and night included
    r#"foreach (['UTC', 'Europe/Zurich', 'Asia/Tokyo'] as $tz) { date_default_timezone_set($tz); foreach ([[1700000000, 47.37, 8.54], [1720000000, 78.2, 15.6], [1703000000, 78.2, 15.6], [1720000000, -33.9, 151.2]] as [$t, $la, $lo]) { echo json_encode(date_sun_info($t, $la, $lo)); foreach ([0, 1, 2] as $f) { echo json_encode([@date_sunrise($t, $f, $la, $lo), @date_sunset($t, $f, $la, $lo, 96, 5.5)]); } echo "\n"; } }"#,
    // #[\Deprecated] on functions and methods: E_USER_DEPRECATED message with since/message parts
    r#"#[\Deprecated(message: "use g()", since: "1.2")] function f() {} #[\Deprecated] function h() {} class C { #[\Deprecated("no")] static function m() {} } set_error_handler(function ($n, $s) { echo "$n $s\n"; return true; }); f(); h(); C::m();"#,
    // hebrev (visual Hebrew + line breaking), zone.tab locations, tzdata version, spl_autoload_extensions
    r#"mt_srand(7); $a = ["\xe0","\xe1","\xf9"," ","\t","\n",".","(","[","/","-","!","a","1","<","\\"]; for ($n = 0; $n < 300; $n++) { $s = ''; for ($i = mt_rand(1, 20); $i > 0; $i--) { $s .= $a[mt_rand(0, 15)]; } foreach ([0, 1, 4, -1] as $m) { echo bin2hex(hebrev($s, $m)), ","; } } echo "\n"; foreach (['Europe/Zurich', 'America/New_York', 'UTC', '+02:00'] as $z) { echo json_encode((new DateTimeZone($z))->getLocation()); } echo timezone_version_get(), spl_autoload_extensions(), spl_autoload_extensions('.x'), spl_autoload_extensions();"#,
    // SPL: lazy RecursiveIteratorIterator with hooks, dual-iterator fetch caching (one current() per step), RecursiveTreeIterator
    r#"$d = ['a' => 1, 'b' => ['c' => 2, 'd' => ['e' => 3]], 'g' => 5, 'h' => []]; class H extends RecursiveIteratorIterator { function beginChildren(): void { echo "<"; } function endChildren(): void { echo ">"; } function nextElement(): void { echo "."; } } foreach ([0, 1, 2] as $m) { $h = new H(new RecursiveArrayIterator($d), $m); $h->setMaxDepth(1); foreach ($h as $k => $v) { echo $k, $h->getDepth(), $h->getSubIterator(0)->key(); } echo "\n"; } class N implements Iterator { private $i = 0; function rewind(): void { echo "R"; $this->i = 0; } function valid(): bool { echo "V"; return $this->i < 4; } function current(): mixed { echo "C"; return $this->i; } function key(): mixed { echo "K"; return $this->i; } function next(): void { echo "N"; $this->i++; } } foreach (new CallbackFilterIterator(new N, fn ($v) => $v % 2 == 0) as $v) { echo "($v)"; } foreach (new LimitIterator(new N, 1, 2) as $v) { echo "($v)"; } echo "\n"; foreach (new RecursiveTreeIterator(new RecursiveArrayIterator($d), 0) as $k => $v) { echo "$k => $v\n"; } echo count(spl_classes()), "\n";"#,
    // engine-internal state of built-in classes stays out of print_r / var_export / (array) / get_object_vars; SplDoublyLinkedList & HashContext debug views
    r#"class X extends CachingIterator { protected $p = 1; } print_r(new X(new ArrayIterator([1]))); print_r(new RecursiveIteratorIterator(new RecursiveArrayIterator([1]))); var_export(new SplObjectStorage); echo json_encode(array_keys((array) new X(new ArrayIterator([])))), json_encode(get_object_vars(new LimitIterator(new ArrayIterator([])))), "\n"; $s = new SplStack; $s->push(1); print_r($s); print_r(new SplQueue); print_r(hash_init('md5'));"#,
    // by-reference-first builtins as string callables: dynamic calls bind the variable, call_user_func warns and works on a copy, array_walk passes the element by reference; pos() reports its own name
    r#"$a = [3, 1, 2]; foreach (['next', 'end', 'prev', 'reset', 'current', 'key', 'pos'] as $f) { var_dump($f($a)); } $f = 'sort'; $f($a); $f = 'array_push'; $f($a, 9); $o = ['k' => [1, 2]]; $f = 'rsort'; $f($o['k']); $f = 'usort'; $f($a, fn ($x, $y) => $y <=> $x); echo json_encode([$a, $o]), "\n"; set_error_handler(function ($n, $s) { echo "$n $s\n"; return true; }); var_dump(call_user_func('sort', [2, 1]), call_user_func_array('next', [[1, 2]])); $w = [[3, 1], [5, 4]]; array_walk($w, 'sort'); echo json_encode($w), "\n"; try { pos(1); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"#,
    // out-parameter builtins as string callables (preg_match's &$matches into a variable, a property, a call_user_func_array reference) and preg zpp TypeErrors
    r#"$f = 'preg_match'; var_dump($f('/(b)(c)?/', 'abc', $m), $m); $a = ['/x(\d)/', 'x5']; var_dump($f(...$a)); $h = 'similar_text'; $h('World', 'Word', $p); $o = new stdClass; $f('/(a)/', 'a', $o->m); $r = 'str_replace'; $r('a', 'b', 'aaa', $c); $q = 'parse_str'; $q('x=1&y[]=2', $out); var_dump(call_user_func_array('preg_match', ['/(a)/', 'a', &$yy])); echo json_encode([$p, $o, $c, $out, $yy]), "\n"; foreach ([['preg_match', [[], '']], ['preg_match', ['/a/', []]], ['preg_quote', [[]]], ['preg_grep', [[], []]], ['preg_replace', [new stdClass, '', '']], ['preg_replace_callback', ['/a/', 'strlen', new stdClass]]] as [$g, $x]) { try { $g(...$x); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }"#,
    // argument unpacking into by-reference parameters (builtins and user functions) binds reference elements; [...$a] keeps shared references
    r#"$args = ['/(b)/', 'abc']; var_dump(preg_match(...$args), preg_match(...['/(a)/', 'a', &$m]), preg_replace(...['/a/', 'b', 'aaa'])); $rest = ['a', &$mm]; preg_match('/(a)/', ...$rest); $x = [3, 1, 2]; $wr = [&$x]; sort(...$wr); $y = [1, 2]; $w2 = [&$y]; var_dump(next(...$w2), array_push(...[&$y, 5])); similar_text(...['World', 'Word', &$pct]); function g(&$v, $d = 0) { $v = $v * 10 + $d; } function h(&...$xs) { foreach ($xs as &$e) { $e++; } } $n = 1; g(...[&$n, 2]); $p = 1; $q = 2; h(...[&$p, &$q]); $u = [&$n]; $t = [...$u]; $t[0] = 7; echo json_encode([$m, $mm, $x, $y, $pct, $n, $p, $q]), "\n";"#,
    // hexdec/octdec/bindec share base_convert's digit scan: prefixes, overflow to float, the invalid-characters deprecation
    r#"set_error_handler(function ($n, $s) { echo "$n $s\n"; return true; }); var_dump(hexdec("zz1"), bindec("12"), octdec("8 7"), hexdec("0x1A"), bindec("0b11"), octdec("0o17"), hexdec(""), hexdec("ffffffffffffffffff"), bindec(str_repeat("1", 64)), octdec("-7"), hexdec(1.5));"#,
    // array_unique flag mapping (SORT_FLAG_CASE, natural, locale, unknown → regular) and the hashed SORT_STRING / SORT_REGULAR paths
    r#"foreach ([2, 10, 5, 13, 6, 14, 0, 1, 3, 9, 4] as $f) { echo $f, json_encode(array_unique(["b", "B", "a", "img01", "img1", "IMG1", "10", "1e1", 10.0, " 10", "A"], $f)), "\n"; } foreach ([["b", "B", "a", "b"], [3, 1, 3, -1], ["1", "01", "x"], [1, "1", "a"], ["a ", "a", " 1", "1"], [1.0, 1], [], [true, 1, "a"]] as $a) { echo json_encode(array_unique($a, SORT_REGULAR)); }"#,
    // SplFixedArray: size/offset validation, fromArray keys, IteratorAggregate + live InternalIterator, serialize/debug views; IteratorIterator is an OuterIterator; exceptions thrown by prelude code carry the user's line
    r#"set_error_handler(function ($n, $s) { echo "$n $s\n"; return true; }); foreach ([fn () => new SplFixedArray(-1), fn () => (new SplFixedArray(2))->setSize(-1), fn () => SplFixedArray::fromArray([-1 => 1]), fn () => (new SplFixedArray(1))[5], fn () => (new SplFixedArray(1))[1.5], fn () => (new SplFixedArray(1))["x"], fn () => (new SplFixedArray(1))[[]], fn () => new InternalIterator] as $f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), " @", $e->getLine(), "\n"; } } $a = SplFixedArray::fromArray([3 => "c", 1 => "a"]); echo json_encode([$a->toArray(), SplFixedArray::fromArray([3 => "c", 1 => "a"], false)->toArray(), $a, get_class($a->getIterator()), isset($a[0]), isset($a["1"])]), "\n"; class F extends SplFixedArray { public $p = "x"; } $f = new F(2); $f[1] = 7; print_r($f); echo serialize($f), "\n"; print_r(unserialize(serialize($f))); $s = new SplFixedArray(3); foreach ($s as $k => $v) { if ($k == 0) { $s[2] = "live"; } echo "$k=", var_export($v, true), " "; } foreach ($s as $k => $v) { foreach ($s as $k2 => $v2) { echo "$k$k2 "; } } $s->setSize(1); echo count($s), (int) (new CachingIterator(new ArrayIterator([])) instanceof OuterIterator), "\n";"#,
    // clone of a Closure, and bindTo/bind copies, start from the original's current static variables in cells of their own
    r#"$c = function () { static $n = 0; return ++$n; }; $c(); $d = clone $c; $e = $c->bindTo(null); $f = Closure::bind($c, null, null); var_dump($c(), $d(), $d(), $e(), $f(), $c()); $s = static fn () => 1; var_dump((clone $s)()); class Q { function m() { return function () { return get_class($this); }; } } $q = (new Q)->m(); var_dump((clone $q)(), $q == clone $q, $q === clone $q);"#,
    // PCRE2 start-of-pattern verbs ((*UTF) = u, limit/optimisation verbs) and Unicode-aware POSIX classes under /u (PCRE2_UCP)
    r#"foreach (['/(*UTF8)\xc3\xa9/', '/(*UTF)\xc3\xa9./', '/(*UCP)\w/u', '/(*LF)a/', '/(*NO_AUTO_POSSESS)a+b/', '/(*LIMIT_MATCH=1000)a/', '/(*UTF)(*UCP)\w+/', '/[[:alpha:]]+/u', '/[^[:alpha:][:digit:]]+/u', '/[[:^alpha:]]/u', '/[[:punct:][:upper:]]+/u', '/[[:alnum:]]+$/u', '/[[:alpha:]]+/', '/[[:^upper:][:digit:]]+/u'] as $p) { $p = stripcslashes($p); var_dump(preg_match($p, "x\u{e9}\u{c0}\u{663}!-ab", $m), $m); }"#,
    // strtotime/modify: timelib `<nth|last> <weekday> of` and `±N weekday(s)` (weekend skipping, text form resets the time)
    r#"date_default_timezone_set('UTC'); foreach (['first monday of next month', 'first monday of january 2025', 'last friday of this month', 'second tuesday of next month', 'last sat of July 2024', 'third wednesday of +1 month', 'last sunday of march 2024 10:00', '+1 weekday', '+5 weekdays', '-3 weekdays', '+0 weekday', '2 weekdays ago', 'next weekday', 'last weekday', '+12 weekdays'] as $s) { foreach ([1706695200, 1706954400, 1707040800] as $b) { echo date('Y-m-d H:i', strtotime($s, $b)), ' '; } echo "\n"; } echo (new DateTimeImmutable('2024-01-31 10:00'))->modify('first monday of next month')->format('c'), "\n";"#,
    // by-reference leaves in a foreach destructuring pattern write back into the element
    r#"$a = [[1, 2], [3, 4]]; foreach ($a as [$x, &$y]) { $y *= 10; } unset($y); echo json_encode($a); $m = [['a' => 1, 'b' => [5]], ['a' => 2, 'b' => [6]]]; foreach ($m as ['a' => $p, 'b' => [&$z]]) { $z += $p; } $z = 100; echo json_encode($m); foreach ($m as $k => list('a' => &$q)) { $q = "k$k"; } unset($q); echo json_encode($m);"#,
];

fn oracle_path() -> Option<String> {
    if let Ok(p) = std::env::var("PHP_ORACLE") {
        if Path::new(&p).exists() {
            return Some(p);
        }
    }
    // Project oracle first (the reference build every gate uses), then the
    // legacy /tmp build.
    for default in ["/opt/homebrew/opt/php/bin/php", "/tmp/php-src/sapi/cli/php"] {
        if Path::new(default).exists() {
            return Some(default.to_string());
        }
    }
    None
}

fn oracle_stdout(php: &str, code: &str) -> Vec<u8> {
    Command::new(php)
        .arg("-n")
        .arg("-r")
        .arg(code)
        .output()
        .expect("spawn oracle")
        .stdout
}

#[test]
fn builtins_match_oracle() {
    let Some(php) = oracle_path() else {
        // Audit Sol 2026-07-30 P1.2: senza oracle questo test era un
        // FALSO VERDE (return = "ok" senza confronti). Ora fallisce
        // forte; PHPR_ALLOW_MISSING_ORACLE=1 e' l'escape ESPLICITO
        // per ambienti senza oracle (CI job non-differential).
        if std::env::var_os("PHPR_ALLOW_MISSING_ORACLE").is_some() {
            eprintln!("SKIPPED-BY-ENV: differential senza oracle");
            return;
        }
        panic!("PHP oracle non trovato: set PHP_ORACLE (o installa l'oracle brew); PHPR_ALLOW_MISSING_ORACLE=1 per saltare ESPLICITAMENTE");
};

    let reg = registry();
    let mut mismatches = Vec::new();
    for code in CORPUS {
        let expected = oracle_stdout(&php, code);
        let wrapped = format!("<?php {code}");
        let got = match run_source_with(b"diff.php", wrapped.as_bytes(), &reg) {
            Ok(o) if o.fatal.is_none() => o.stdout,
            Ok(o) => {
                mismatches.push(format!("{code}\n  evaluator fatal: {:?}", o.fatal));
                continue;
            }
            Err(e) => {
                mismatches.push(format!("{code}\n  lower error: {e}"));
                continue;
            }
        };
        if got != expected {
            mismatches.push(format!(
                "{code}\n  oracle:    {:?}\n  evaluator: {:?}",
                String::from_utf8_lossy(&expected),
                String::from_utf8_lossy(&got)
            ));
        }
    }

    assert!(
        mismatches.is_empty(),
        "{} / {} differential mismatches:\n{}",
        mismatches.len(),
        CORPUS.len(),
        mismatches.join("\n")
    );
}
