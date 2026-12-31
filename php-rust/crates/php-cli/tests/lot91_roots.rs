//! S-195, lot 91: by-reference foreach over ArrayObject/ArrayIterator, and class-A roots of ext/spl and
//! ext/reflection (round 4). Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn foreach_by_reference_walks_an_array_object_in_place() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class AI3 extends ArrayIterator {} class T { public $a = 1; public $b = 2; } class AG implements IteratorAggregate { function __construct(public $i) {} function getIterator(): Iterator { return $this->i; } }
t('ao write', function () { $o = new ArrayObject([1, 2, 3]); foreach ($o as &$v) { $v *= 2; } unset($v); return $o->getArrayCopy(); });
t('ai write', function () { $o = new ArrayIterator(['a' => 1, 'b' => 2]); foreach ($o as $k => &$v) { $v = "$k!"; } unset($v); return $o->getArrayCopy(); });
t('ai3 write', function () { $o = new AI3([1, 2]); foreach ($o as &$v) { $v++; } unset($v); return $o->getArrayCopy(); });
t('ao append', function () { $o = new ArrayObject([1, 2]); $n = 0; foreach ($o as &$v) { if ($n++ < 2) { $o[] = 9; } } unset($v); return [$n, $o->getArrayCopy()]; });
t('ao break', function () { $o = new ArrayObject([1, 2, 3]); foreach ($o as &$v) { $v = 0; break; } unset($v); return $o->getArrayCopy(); });
t('ao obj', function () { $x = new T; $o = @new ArrayObject($x); foreach ($o as $k => &$v) { $v = $v * 10; } unset($v); return $x; });
t('ag(ai)', function () { $i = new ArrayIterator([1, 2]); $o = new AG($i); foreach ($o as &$v) { $v = 7; } unset($v); return $i->getArrayCopy(); });
t('ao nested', function () { $o = new ArrayObject([[1], [2]]); foreach ($o as &$v) { $v[] = 5; } unset($v); return $o->getArrayCopy(); });
t('ao itclass', function () { $o = new ArrayObject([1, 2], 0, 'AI3'); foreach ($o as &$v) { $v = 4; } unset($v); return $o->getArrayCopy(); });
t('ai pos after', function () { $o = new ArrayIterator([1, 2, 3]); foreach ($o as &$v) { if ($v == 2) break; } unset($v); return [$o->valid(), $o->key()]; });
t('ao unset in loop', function () { $o = new ArrayObject([1, 2, 3]); $n = 0; foreach ($o as $k => &$v) { $n++; if ($k == 0) unset($o[1]); } unset($v); return [$n, $o->getArrayCopy()]; });
t('ao byval still', function () { $o = new ArrayObject([1, 2]); foreach ($o as $v) { $v = 9; } return $o->getArrayCopy(); });"#,
        r#"ao write: [2,4,6]
ai write: {"a":"a!","b":"b!"}
ai3 write: [2,3]
ao append: [4,[1,2,9,9]]
ao break: [0,2,3]
ao obj: {"a":10,"b":20}
ag(ai): [7,7]
ao nested: [[1,5],[2,5]]
ao itclass: [4,4]
ai pos after: [true,1]
ao unset in loop: [2,{"0":1,"2":3}]
ao byval still: [1,2]"#,
        0,
    );
}

#[test]
fn array_iterator_past_the_end_gives_null_silently() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('ai past', function () { $i = new ArrayIterator([1]); $i->next(); return [$i->current(), $i->key(), $i->valid()]; }); t('ai empty', function () { $i = new ArrayIterator([]); return [$i->current(), $i->key()]; }); t('ai nullval', function () { $i = new ArrayIterator(['k' => null]); return [$i->current(), $i->key(), $i->valid()]; }); t('rai', function () { $i = new RecursiveArrayIterator([[1]]); $i->next(); return $i->hasChildren(); });"#,
        r#"ai past: [null,null,false]
ai empty: [null,null]
ai nullval: [null,"k",true]
rai: false"#,
        0,
    );
}

#[test]
fn a_callback_is_refused_on_entry_with_its_reason() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('cfi ok', fn() => iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1, 2, 3]), fn($v) => $v > 1))); t('cfi null', fn() => new CallbackFilterIterator(new ArrayIterator([1]), null)); t('cfi bad', fn() => new CallbackFilterIterator(new ArrayIterator([1]), 'nope_fn')); t('cfi bad2', fn() => new CallbackFilterIterator(new ArrayIterator([1]), ['X', 'y'])); t('cfi one', fn() => new CallbackFilterIterator(new ArrayIterator([1]), ['X']));
t('apply ok', fn() => iterator_apply($i = new ArrayIterator([1, 2]), fn() => true)); t('apply bad', fn() => iterator_apply(new ArrayIterator([1, 2]), 'nope_fn')); t('apply args', fn() => iterator_apply(new ArrayIterator([1, 2]), 'strlen', 5));"#,
        r#"cfi ok: {"1":2,"2":3}
cfi null: TypeError: CallbackFilterIterator::__construct(): Argument #2 ($callback) must be a valid callback, no array or string given
cfi bad: TypeError: CallbackFilterIterator::__construct(): Argument #2 ($callback) must be a valid callback, function "nope_fn" not found or invalid function name
cfi bad2: TypeError: CallbackFilterIterator::__construct(): Argument #2 ($callback) must be a valid callback, class "X" not found
cfi one: TypeError: CallbackFilterIterator::__construct(): Argument #2 ($callback) must be a valid callback, array callback must have exactly two members
apply ok: 2
apply bad: TypeError: iterator_apply(): Argument #2 ($callback) must be a valid callback, function "nope_fn" not found or invalid function name
apply args: TypeError: iterator_apply(): Argument #3 ($args) must be of type ?array, int given"#,
        0,
    );
}

#[test]
fn glob_iterator_without_constructor_is_not_initialized() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('glob', fn() => count((new ReflectionClass('GlobIterator'))->newInstanceWithoutConstructor())); t('glob ok', fn() => count(new GlobIterator('/nonexistent-dir-xyz/*')));"#,
        r#"glob: Error: GlobIterator is not initialized
glob ok: 0"#,
        0,
    );
}

#[test]
fn caching_and_append_iterators_check_their_argument_types() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('ci offs', function () { $c = new CachingIterator(new ArrayIterator(['a' => 1, 5 => 2]), CachingIterator::FULL_CACHE); foreach ($c as $v); return [isset($c['a']), isset($c[5]), $c[5], $c['a'], isset($c[7])]; });
t('ci obj', function () { $c = new CachingIterator(new ArrayIterator([1]), CachingIterator::FULL_CACHE); foreach ($c as $v); return $c->offsetExists(new stdClass); }); t('ci obj2', function () { $c = new CachingIterator(new ArrayIterator([1]), CachingIterator::FULL_CACHE); foreach ($c as $v); return $c->offsetGet([]); });
t('app ok', function () { $a = new AppendIterator; $a->append(new ArrayIterator([1])); $a->append(new ArrayIterator([2])); return iterator_to_array($a, false); }); t('app arr', function () { $a = new AppendIterator; $a->append([]); }); t('app agg', function () { $a = new AppendIterator; $a->append(new ArrayObject([1])); });"#,
        r#"ci offs: [true,true,2,1,false]
ci obj: TypeError: CachingIterator::offsetExists(): Argument #1 ($key) must be of type string, stdClass given
ci obj2: TypeError: CachingIterator::offsetGet(): Argument #1 ($key) must be of type string, array given
app ok: [1,2]
app arr: TypeError: AppendIterator::append(): Argument #1 ($iterator) must be of type Iterator, array given
app agg: TypeError: AppendIterator::append(): Argument #1 ($iterator) must be of type Iterator, ArrayObject given"#,
        0,
    );
}

#[test]
fn recursive_array_iterator_refuses_scalar_children() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('rai kids', function () { $i = new RecursiveArrayIterator([[1], 7, 'x']); $r = []; foreach ($i as $k => $v) { try { $r[] = get_class($i->getChildren()); } catch (TypeError $e) { $r[] = $e->getMessage(); } } return $r; });"#,
        r#"rai kids: ["RecursiveArrayIterator","ArrayIterator::__construct(): Argument #1 ($array) must be of type array, int given","ArrayIterator::__construct(): Argument #1 ($array) must be of type array, string given"]"#,
        0,
    );
}

#[test]
fn multiple_iterator_has_debug_info() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class MyMi extends MultipleIterator { public function __debugInfo(): array { return ['parent' => count(parent::__debugInfo())]; } } t('mi dbg', function () { $m = new MultipleIterator; $m->attachIterator(new ArrayIterator([1]), 'x'); $d = $m->__debugInfo(); return [array_keys($d), array_keys(current($d)[0]), current($d)[0]['inf']]; }); t('mi sub', function () { return (new MyMi)->__debugInfo(); });"#,
        r#"mi dbg: [["\u0000SplObjectStorage\u0000storage"],["obj","inf"],"x"]
mi sub: {"parent":1}"#,
        0,
    );
}

#[test]
fn count_converts_what_countable_returns_to_int() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class C implements Countable { function __construct(public $r) {} #[ReturnTypeWillChange] function count() { return $this->r; } } foreach ([3, "7", "hello", 2.9, true, null, [1, 2], [], "12abc"] as $r) { t('count ' . json_encode($r), fn() => count(new C($r))); } t('count ao', fn() => count(new ArrayObject([1, 2]))); set_error_handler(function ($n, $s) { echo "[$s]"; return true; }); t('count obj', fn() => count(new C(new stdClass)));"#,
        r#"count 3: 3
count "7": 7
count "hello": 0
count 2.9: 2
count true: 1
count null: 0
count [1,2]: 1
count []: 0
count "12abc": 12
count ao: 2
count obj: [Object of class stdClass could not be converted to int]1"#,
        0,
    );
}

#[test]
fn recursive_regex_iterator_descends_into_arrays() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('rri', function () { $r = []; foreach (new RecursiveIteratorIterator(new RecursiveRegexIterator(new RecursiveArrayIterator(['Foo', ['Bar', 'x', []], 'FooBar', [], ['Baz']]), '/Bar/')) as $k => $v) { $r[] = "$k=$v"; } return $r; }); t('rri key', function () { $r = []; foreach (new RecursiveIteratorIterator(new RecursiveRegexIterator(new RecursiveArrayIterator(['a1' => 'x', 'b' => ['a2' => 'y', 'c' => 'z']]), '/^a/', 0, RegexIterator::USE_KEY)) as $k => $v) { $r[] = "$k=$v"; } return $r; }); t('plain', fn() => iterator_to_array(new RegexIterator(new ArrayIterator(['a', ['a'], 'b']), '/a/')));"#,
        r#"rri: ["0=Bar","2=FooBar"]
rri key: ["a1=x","a2=y"]
plain: ["a"]"#,
        0,
    );
}

#[test]
fn reflection_class_get_property_takes_a_qualified_name() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class P { private static $ps = 1; public $pub; protected $pro; private $pri; } class S extends P { public $own; } interface I {} foreach (['P::pub', 'P::pri', 'P::pro', 'S::own', 'P::nope', 'X::pub', 'I::pub', 'p::pub', 'P::', '::pub', 'pub', 'own', 'pri', 'P::ps'] as $q) { t("getProperty $q", function () use ($q) { $p = (new ReflectionClass('S'))->getProperty($q); return [$p->class, $p->name]; }); }"#,
        r#"getProperty P::pub: ["P","pub"]
getProperty P::pri: ["P","pri"]
getProperty P::pro: ["P","pro"]
getProperty S::own: ["S","own"]
getProperty P::nope: ReflectionException: Property P::$nope does not exist
getProperty X::pub: ReflectionException: Class "x" does not exist
getProperty I::pub: ReflectionException: Fully qualified property name I::$pub does not specify a base class of S
getProperty p::pub: ["P","pub"]
getProperty P::: ReflectionException: Property P::$ does not exist
getProperty ::pub: ReflectionException: Class "" does not exist
getProperty pub: ["P","pub"]
getProperty own: ["S","own"]
getProperty pri: ReflectionException: Property S::$pri does not exist
getProperty P::ps: ["P","ps"]"#,
        0,
    );
}

#[test]
fn reflection_enum_get_case_tells_a_constant_from_a_missing_case() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } enum E1 { case A; const X = 1; } t('case', fn() => (new ReflectionEnum('E1'))->getCase('X')); t('case2', fn() => (new ReflectionEnum('E1'))->getCase('Q')); t('case3', fn() => (new ReflectionEnum('E1'))->getCase('A')->name);"#,
        r#"case: ReflectionException: E1::X is not a case
case2: ReflectionException: Case E1::Q does not exist
case3: "A""#,
        0,
    );
}

#[test]
fn reflection_class_has_method_sees_a_private_method_of_an_ancestor() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class P { private function f() {} } class S extends P {} class S2 extends S {} interface I { function i(); } abstract class AB implements I {} t('hasMethod', fn() => [(new ReflectionClass('S'))->hasMethod('f'), (new ReflectionClass('S2'))->hasMethod('F'), (new ReflectionClass('S'))->hasMethod('nope'), (new ReflectionClass('AB'))->hasMethod('i'), (new ReflectionClass('I'))->hasMethod('i')]);"#,
        r#"hasMethod: [true,true,false,true,true]"#,
        0,
    );
}

#[test]
fn a_default_before_a_required_parameter_is_not_available() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } set_error_handler(fn() => true); function d1($a = 1, $b) {} function d2($a, $b = 2) {} function d3(int $a = null, $b = 3, ...$c) {} class K { function __construct(public $a = 1, $b) {} } t('defaults', function () { $r = []; foreach (['d1', 'd2', 'd3'] as $f) { foreach ((new ReflectionFunction($f))->getParameters() as $p) { $r[] = $f . $p->name . (int)$p->isDefaultValueAvailable() . (int)$p->isOptional(); } } foreach ((new ReflectionMethod('K', '__construct'))->getParameters() as $p) { $r[] = 'K' . $p->name . (int)$p->isDefaultValueAvailable(); } return $r; }); t('default val', fn() => (new ReflectionFunction('d1'))->getParameters()[0]->getDefaultValue()); t('internal', function () { $r = []; foreach ((new ReflectionFunction('array_slice'))->getParameters() as $p) { $r[] = $p->name . (int)$p->isDefaultValueAvailable(); } return $r; });"#,
        r#"Deprecated: d1(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Deprecated: d3(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: K::__construct(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1
defaults: ["d1a00","d1b00","d2a00","d2b11","d3a11","d3b11","d3c01","Ka0","Kb0"]
default val: ReflectionException: Internal error: Failed to retrieve the default value
internal: ["array0","offset0","length1","preserve_keys1"]"#,
        0,
    );
}

#[test]
fn the_engine_own_classes_are_final_for_reflection() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('final', fn() => array_map(fn($c) => (new ReflectionClass($c))->isFinal(), ['Generator', 'Closure', 'Fiber', 'ArrayObject', 'stdClass'])); t('niwc', fn() => (new ReflectionClass('Generator'))->newInstanceWithoutConstructor());"#,
        r#"final: [true,true,true,false,false]
niwc: ReflectionException: Class Generator is an internal class marked as final that cannot be instantiated without invoking its constructor"#,
        0,
    );
}

#[test]
fn reflection_parameter_get_class_of_a_closure_uses_its_scope() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class Q1 { function m() { return function (self $a, parent $b = null) {}; } } class Q2 extends Q1 { function m2() { return function (self $a, parent $b) {}; } } t('getClass', function () { $r = []; foreach ([(new Q1)->m(), (new Q2)->m2(), function (self $x) {}] as $c) { foreach ((new ReflectionFunction($c))->getParameters() as $p) { try { $r[] = @$p->getClass()->name; } catch (Throwable $e) { $r[] = $e->getMessage(); } } } return $r; });"#,
        r#"Deprecated: {closure:Q1::m():1}(): Implicitly marking parameter $b as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
getClass: ["Q1","Parameter uses \"parent\" as type although class does not have a parent","Q2","Q1","Parameter uses \"self\" as type but function is not a class member"]"#,
        0,
    );
}

#[test]
fn reflection_attribute_has_a_private_constructor() {
    check(
        r#"function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } #[Attribute] class A {} class Foo { #[A] public function bar() {} } t('new', function () { return new ReflectionAttribute; }); t('invoke', function () { $at = (new ReflectionMethod('Foo', 'bar'))->getAttributes()[0]; $m = new ReflectionMethod($at, '__construct'); return [$m->isPrivate(), $m->invoke($at, 0, 1, 2)]; }); t('still works', fn() => get_class((new ReflectionMethod('Foo', 'bar'))->getAttributes()[0]->newInstance()));"#,
        r#"new: Error: Call to private ReflectionAttribute::__construct() from global scope
invoke: ReflectionException: Cannot directly instantiate ReflectionAttribute
still works: "A""#,
        0,
    );
}
