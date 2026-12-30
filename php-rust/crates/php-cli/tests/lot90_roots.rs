//! S-195, lot 90: named arguments over the defaults of a builtin, RegexIterator setters, dynamic properties in
//! ReflectionObject::getProperties(), ReflectionMethod::$class, by-reference foreach over an iterator.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a_named_argument_may_skip_a_default_of_a_builtin() {
    check(
        r#"$fp = fopen("php://memory", "w+"); var_dump(fputcsv($fp, ["a", "b"], escape: "")); rewind($fp); var_dump(fgetcsv($fp, escape: "")); var_dump(str_getcsv("a,b", escape: "")); var_dump(fputcsv($fp, ["a"], eol: "\r\n"));
try { fputcsv($fp, ["a"], nope: 1); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
var_dump(trim(string: " a "), rtrim("xa", characters: "a"), wordwrap("aaa bbb", cut_long_words: true), wordwrap("aaa bbb ccc", width: 3, cut_long_words: true), ucwords(string: "a b-c"), bin2hex(chunk_split(string: "abcd")), ltrim(characters: "x", string: "xa"), chop(string: "a  "), count(timezone_identifiers_list(countryCode: "IT")) > 0);"#,
        r#"int(4)
array(2) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "b"
}
array(2) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "b"
}
int(3)
Error: Unknown named parameter $nope
string(1) "a"
string(1) "x"
string(7) "aaa bbb"
string(11) "aaa
bbb
ccc"
string(5) "A B-c"
string(12) "616263640d0a"
string(1) "a"
string(1) "a"
bool(true)"#,
        0,
    );
}

#[test]
fn regex_iterator_has_its_setters_and_refuses_an_array_value() {
    check(
        r#"$i = new RegexIterator(new ArrayIterator(["a", "b"]), "/a/"); var_dump($i->getFlags(), $i->getMode(), $i->getPregFlags()); $i->setFlags(3); $i->setPregFlags(256); var_dump($i->getFlags(), $i->getPregFlags());
foreach ([-1, 5, "x", 4, "2"] as $m) { try { $i->setMode($m); var_dump($i->getMode()); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
try { $i->setFlags("x"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
foreach ([0, 1, 2, 3, 4] as $mode) { $r = new RegexIterator(new ArrayIterator(["a", [], "b" => ["a"], "ca"]), "/a/", $mode); $r->replacement = "X"; foreach ($r as $k => $v) { echo $mode, ":", $k, " "; } echo "\n"; }
$r = new RegexIterator(new ArrayIterator(["a", [], "zz"]), "/a/", 0, RegexIterator::INVERT_MATCH); foreach ($r as $k => $v) { echo "inv:$k "; } echo "\n";"#,
        r#"int(0)
int(0)
int(0)
int(3)
int(256)
ValueError: RegexIterator::setMode(): Argument #1 ($mode) must be RegexIterator::MATCH, RegexIterator::GET_MATCH, RegexIterator::ALL_MATCHES, RegexIterator::SPLIT, or RegexIterator::REPLACE
ValueError: RegexIterator::setMode(): Argument #1 ($mode) must be RegexIterator::MATCH, RegexIterator::GET_MATCH, RegexIterator::ALL_MATCHES, RegexIterator::SPLIT, or RegexIterator::REPLACE
TypeError: RegexIterator::setMode(): Argument #1 ($mode) must be of type int, string given
int(4)
int(2)
TypeError: RegexIterator::setFlags(): Argument #1 ($flags) must be of type int, string given
0:0 0:2 
1:0 1:2 
2:0 2:2 
3:0 3:2 
4:0 4:2 
inv:2"#,
        0,
    );
}

#[test]
fn reflection_object_lists_the_dynamic_properties() {
    check(
        r#"#[AllowDynamicProperties] class C { public $a = 1; protected $b; private $c; static $s; } $o = new C; $o->dyn = 1; $o->{"1"} = 2; $r = new ReflectionObject($o);
foreach ([null, 1, 4, 16, 3, 2] as $f) { echo json_encode($f), ": "; foreach ($f === null ? $r->getProperties() : $r->getProperties($f) as $p) { echo $p->class, "::", $p->name, "(", $p->isDefault() ? "d" : "dyn", ") "; } echo "\n"; }
$s = new stdClass; $s->x = 1; var_dump(count((new ReflectionObject($s))->getProperties()), count((new ReflectionClass($s))->getProperties())); unset($o->a); echo count($r->getProperties()), "\n";
foreach ((new ReflectionObject($s))->getProperties() as $p) { var_dump($p->getValue($s), $p->isPublic(), $p->getDeclaringClass()->name); }"#,
        r#"null: C::a(d) C::b(d) C::c(d) C::s(d) C::dyn(dyn) C::1(dyn) 
1: C::a(d) C::s(d) C::dyn(dyn) C::1(dyn) 
4: C::c(d) 
16: C::s(d) 
3: C::a(d) C::b(d) C::s(d) C::dyn(dyn) C::1(dyn) 
2: C::b(d) 
int(1)
int(0)
6
int(1)
bool(true)
string(8) "stdClass""#,
        0,
    );
}

#[test]
fn reflection_method_class_is_the_declaring_class() {
    check(
        r#"interface I { function i(); } trait T { function t() {} static function ts() {} } abstract class P implements I { use T; function f() {} private function pv() {} static function st() { return static::class; } abstract function ab(); function who() { return static::class; } } class S extends P { function ab() {} function i() {} } class S2 extends S { function f() {} }
foreach ([['S','f'],['S','t'],['S','ts'],['S','st'],['S','ab'],['S','i'],['P','i'],['P','t'],['S2','f'],['S2','t'],['S2','ab'],['S','F'],['s2','WHO']] as [$c, $m]) { $r = new ReflectionMethod($c, $m); echo "$c::$m => ", $r->class, " / ", $r->getDeclaringClass()->name, " / ", $r->name, "\n"; }
foreach ((new ReflectionClass('S2'))->getMethods() as $m) { echo $m->class, "::", $m->name, " "; } echo "\n";
var_dump((new ReflectionMethod('S2', 'st'))->invoke(null), (new ReflectionMethod('S2', 'who'))->invoke(new S2), (new ReflectionMethod('S2', 'who'))->getClosure(new S2)(), (new ReflectionMethod(new S2, 'pv'))->class);
echo (new ReflectionMethod('RecursiveArrayIterator', 'count'))->class, " ", (new ReflectionMethod('ErrorException', 'getMessage'))->class, "\n"; $x = new ReflectionMethod('S2', 't'); echo $x->name, " ", $x->class, "\n";"#,
        r#"S::f => P / P / f
S::t => P / P / t
S::ts => P / P / ts
S::st => P / P / st
S::ab => S / S / ab
S::i => S / S / i
P::i => I / I / i
P::t => P / P / t
S2::f => S2 / S2 / f
S2::t => P / P / t
S2::ab => S / S / ab
S::F => P / P / f
s2::WHO => P / P / who
S2::f S::ab S::i P::st P::who P::t P::ts 
string(2) "S2"
string(2) "S2"
string(2) "S2"
string(1) "P"
ArrayIterator Exception
t P"#,
        0,
    );
}

#[test]
fn foreach_by_reference_refuses_an_iterator() {
    check(
        r#"class U implements Iterator { function current(): mixed { return 1; } function key(): mixed { return 0; } function next(): void {} function rewind(): void {} function valid(): bool { return false; } }
class AG implements IteratorAggregate { function __construct(public $i) {} function getIterator(): Iterator { return $this->i; } } class GG implements IteratorAggregate { function getIterator(): Generator { yield 1; } } class GR implements IteratorAggregate { function &getIterator(): Generator { $x = 1; yield $x; } }
class AI2 extends ArrayIterator { function current(): mixed { return 5; } } class AO2 extends ArrayObject { function getIterator(): Iterator { return new U; } }
$l = new SplDoublyLinkedList; $l[] = 1; $h = new SplMinHeap; $h->insert(1); $s = new SplObjectStorage; $s[new stdClass] = 1; $f = new SplFixedArray(1); $q = new SplQueue; $q[] = 1;
foreach (['U' => new U, 'AG(U)' => new AG(new U), 'GG' => new GG, 'GR' => new GR, 'AO2' => new AO2([1]), 'AI2' => new AI2([1]), 'DLL' => $l, 'heap' => $h, 'SOS' => $s, 'fixed' => $f, 'queue' => $q, 'II' => new IteratorIterator(new ArrayIterator([1])), 'std' => (object)['a' => 1], 'gen' => (function &() { $x = 1; yield $x; })(), 'empty' => new EmptyIterator, 'caching' => new CachingIterator(new ArrayIterator([1])), 'limit' => new LimitIterator(new ArrayIterator([1])), 'arr' => [1, 2]] as $n => $o) {
  try { $c = 0; foreach ($o as &$v) { $c++; } unset($v); echo "$n: $c\n"; } catch (Throwable $e) { echo "$n: ", get_class($e), ": ", $e->getMessage(), "\n"; } }
foreach (new ArrayIterator([1]) as $v) { echo "byval ok\n"; } echo "end\n";"#,
        r#"U: Error: An iterator cannot be used with foreach by reference
AG(U): Error: An iterator cannot be used with foreach by reference
GG: Exception: You can only iterate a generator by-reference if it declared that it yields by-reference
GR: 1
AO2: Error: An iterator cannot be used with foreach by reference
AI2: Error: An iterator cannot be used with foreach by reference
DLL: Error: An iterator cannot be used with foreach by reference
heap: Error: An iterator cannot be used with foreach by reference
SOS: Error: An iterator cannot be used with foreach by reference
fixed: Error: An iterator cannot be used with foreach by reference
queue: Error: An iterator cannot be used with foreach by reference
II: Error: An iterator cannot be used with foreach by reference
std: 1
gen: 1
empty: Error: An iterator cannot be used with foreach by reference
caching: Error: An iterator cannot be used with foreach by reference
limit: Error: An iterator cannot be used with foreach by reference
arr: 2
byval ok
end"#,
        0,
    );
}
