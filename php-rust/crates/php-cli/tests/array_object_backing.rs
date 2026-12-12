//! S-195, cure 96 — an object as the backing array of ArrayObject/ArrayIterator: the 8.5 deprecation, overloaded objects and enums refused
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c96_backing_0() {
    check(r##"$o = new stdClass; $o->a = 1; $x = new ArrayObject($o); var_dump(count($x)); $y = new ArrayIterator($o); var_dump(count($y));"##, r##"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
int(1)

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
int(1)"##, 0);
}

#[test]
fn c96_backing_1() {
    check(r##"class X extends ArrayObject {} class Y extends ArrayIterator {} class Z extends ArrayObject { function __construct($a) { parent::__construct($a); } } $o = new stdClass;
new X($o);
new Y($o);
new Z($o);
new ArrayObject(new ArrayObject([1]));
new ArrayIterator(new ArrayIterator([1]));
new RecursiveArrayIterator($o);"##, r##"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 2

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 3

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 5

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 6

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 7"##, 0);
}

#[test]
fn c96_backing_2() {
    check(r##"enum E { case A; } foreach ([fn() => new SensitiveParameterValue(1), fn() => new DateTime("2020-01-01"), fn() => new DateTimeImmutable("2020-01-01"), fn() => new DateTimeZone("UTC"), fn() => new DateInterval("P1D"), fn() => new SplFixedArray(2), fn() => new WeakMap, fn() => E::A, fn() => new stdClass, fn() => new ArrayObject([1, 2])] as $i => $f) { foreach (["ArrayObject", "ArrayIterator"] as $k) { try { $r = new $k($f()); echo $i, " ", $k, " ok\n"; } catch (Throwable $e) { echo $i, " ", $k, " ", get_class($e), ": ", $e->getMessage(), "\n"; } } }"##, r##"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
0 ArrayObject InvalidArgumentException: Overloaded object of type SensitiveParameterValue is not compatible with ArrayObject

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
0 ArrayIterator InvalidArgumentException: Overloaded object of type SensitiveParameterValue is not compatible with ArrayIterator

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
1 ArrayObject InvalidArgumentException: Overloaded object of type DateTime is not compatible with ArrayObject

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
1 ArrayIterator InvalidArgumentException: Overloaded object of type DateTime is not compatible with ArrayIterator

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
2 ArrayObject InvalidArgumentException: Overloaded object of type DateTimeImmutable is not compatible with ArrayObject

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
2 ArrayIterator InvalidArgumentException: Overloaded object of type DateTimeImmutable is not compatible with ArrayIterator

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
3 ArrayObject InvalidArgumentException: Overloaded object of type DateTimeZone is not compatible with ArrayObject

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
3 ArrayIterator InvalidArgumentException: Overloaded object of type DateTimeZone is not compatible with ArrayIterator

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
4 ArrayObject InvalidArgumentException: Overloaded object of type DateInterval is not compatible with ArrayObject

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
4 ArrayIterator InvalidArgumentException: Overloaded object of type DateInterval is not compatible with ArrayIterator

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
5 ArrayObject InvalidArgumentException: Overloaded object of type SplFixedArray is not compatible with ArrayObject

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
5 ArrayIterator InvalidArgumentException: Overloaded object of type SplFixedArray is not compatible with ArrayIterator

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
6 ArrayObject InvalidArgumentException: Overloaded object of type WeakMap is not compatible with ArrayObject

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
6 ArrayIterator InvalidArgumentException: Overloaded object of type WeakMap is not compatible with ArrayIterator

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
7 ArrayObject InvalidArgumentException: Enums are not compatible with ArrayObject

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
7 ArrayIterator InvalidArgumentException: Enums are not compatible with ArrayIterator

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
8 ArrayObject ok

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
8 ArrayIterator ok

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
9 ArrayObject ok

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
9 ArrayIterator ok"##, 0);
}

#[test]
fn c96_backing_3() {
    check(r##"class M extends ArrayObject {} class D2 extends DateTime {} try { new M(new D2("2020-01-01")); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } new ArrayObject([1]); new ArrayIterator([]); new ArrayObject; echo "done\n";"##, r##"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
InvalidArgumentException: Overloaded object of type D2 is not compatible with M
done"##, 0);
}

#[test]
fn c96_backing_4() {
    check(r##"set_error_handler(function ($n, $s) { echo "H: $n $s\n"; return true; }); $a = new ArrayObject(new stdClass); var_dump($a instanceof ArrayObject); set_error_handler(function ($n, $s) { throw new ErrorException($s); }); try { new ArrayObject(new stdClass); } catch (ErrorException $e) { echo "E: ", $e->getMessage(), "\n"; }"##, r##"H: 8192 ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants
bool(true)
E: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants"##, 0);
}
