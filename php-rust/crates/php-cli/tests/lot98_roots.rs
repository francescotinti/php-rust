//! S-195, lot 98: the prototypes of PHP's internal methods (deprecated tentative return types, Fatals of signature), the
//! pointer builtins on an object, composite types in reflection, the extension and the types of internal methods in reflection.
//! Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn d_abstract_mid() {
    check(
        r###"abstract class A implements Countable {}
class B extends A {
    function count() { return 1; }
}
echo "ok\n";"###,
        r###"Deprecated: Return type of B::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 3
ok"###,
        0,
    );
}

#[test]
fn d_abstract_redecl() {
    check(
        r###"abstract class A implements Countable {
    abstract function count();
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_aggregate() {
    check(
        r###"class A implements IteratorAggregate {
    function getIterator() { return new ArrayIterator([]); }
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::getIterator() should either be compatible with IteratorAggregate::getIterator(): Traversable, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_anon_ext() {
    check(
        r###"$o = new class extends DateTime {
    function getTimezone() {}
};
echo "ok\n";"###,
        r###"Deprecated: Return type of DateTime@anonymous::getTimezone() should either be compatible with DateTime::getTimezone(): DateTimeZone|false, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_anon() {
    check(
        r###"$o = new class implements Countable {
    function count() { return 1; }
};
echo "ok\n";"###,
        r###"Deprecated: Return type of Countable@anonymous::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_cond() {
    check(
        r###"if (true) {
    class A implements Countable {
        function count() { return 1; }
    }
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 3
ok"###,
        0,
    );
}

#[test]
fn d_defaults() {
    check(
        r###"class MyDateTimeZone extends DateTimeZone {
    public static function listIdentifiers(int $timezoneGroup = DateTimeZone::ALL, ?string $countryCode = null): string { return ""; }
}
echo "ok\n";"###,
        r###"Deprecated: Return type of MyDateTimeZone::listIdentifiers(int $timezoneGroup = DateTimeZone::ALL, ?string $countryCode = null): string should either be compatible with DateTimeZone::listIdentifiers(int $timezoneGroup = DateTimeZone::ALL, ?string $countryCode = null): array, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_eval_decl() {
    check(
        r###"eval('class A implements Countable { function count() { return 1; } }');
echo "ok\n";"###,
        r###"Deprecated: Return type of A::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code(1) : eval()'d code on line 1
ok"###,
        0,
    );
}

#[test]
fn d_ext_two() {
    check(
        r###"class A extends ArrayObject {
    function count() { return 1; }

    function offsetGet($k) { return 1; }
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::offsetGet($k) should either be compatible with ArrayObject::offsetGet(mixed $key): mixed, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 4

Deprecated: Return type of A::count() should either be compatible with ArrayObject::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_handler_false() {
    check(
        r###"set_error_handler(function ($n, $s) { echo "H\n"; return false; });
class A implements Countable {
    function count() { return 1; }
}
echo "ok\n";"###,
        r###"H

Deprecated: Return type of A::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 3
ok"###,
        0,
    );
}

#[test]
fn d_handler() {
    check(
        r###"set_error_handler(function ($n, $s, $f, $l) { echo "H:$n:$s:", basename($f), ":$l\n"; });
class A implements Countable {
    function count() { return 1; }
}
echo "ok\n";"###,
        r###"H:8192:Return type of A::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice:Command line code:3
ok"###,
        0,
    );
}

#[test]
fn d_iface_child() {
    check(
        r###"interface I extends Countable {
    function count();
}
echo "ok\n";"###,
        r###"Deprecated: Return type of I::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_iterator_all() {
    check(
        r###"class A implements Iterator {
    function current() {}
    function key() {}
    function next() {}
    function rewind() {}
    function valid() {}
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::current() should either be compatible with Iterator::current(): mixed, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2

Deprecated: Return type of A::next() should either be compatible with Iterator::next(): void, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 4

Deprecated: Return type of A::key() should either be compatible with Iterator::key(): mixed, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 3

Deprecated: Return type of A::valid() should either be compatible with Iterator::valid(): bool, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 6

Deprecated: Return type of A::rewind() should either be compatible with Iterator::rewind(): void, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 5
ok"###,
        0,
    );
}

#[test]
fn d_json() {
    check(
        r###"class A implements JsonSerializable {
    function jsonSerialize() { return 1; }
}
echo json_encode(new A), "\n";"###,
        r###"Deprecated: Return type of A::jsonSerialize() should either be compatible with JsonSerializable::jsonSerialize(): mixed, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
1"###,
        0,
    );
}

#[test]
fn d_missing() {
    check(
        r###"class A implements Countable {
    function count() { return 1; }
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_nullable_narrow_bad() {
    check(
        r###"class A extends ArrayIterator {
    function current(): ?int { return 1; }
    function key(): int { return 1; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn d_order_two_classes() {
    check(
        r###"class A implements Countable { function count() {} }
class B implements Countable { function count() {} }
echo "ok\n";"###,
        r###"Deprecated: Return type of A::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 1

Deprecated: Return type of B::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_record() {
    check(
        r###"set_error_handler(function ($code, $msg) {
    echo "Error: $msg\n";
    new class extends DateTime {
    };
});
new class extends DateTime {
    function getTimezone() {}
};"###,
        r###"Error: Return type of DateTime@anonymous::getTimezone() should either be compatible with DateTime::getTimezone(): DateTimeZone|false, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice"###,
        0,
    );
}

#[test]
fn d_silenced() {
    check(
        r###"error_reporting(E_ALL & ~E_DEPRECATED);
class A implements Countable {
    function count() { return 1; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn d_static_m() {
    check(
        r###"class A extends DateTime {
    static function createFromFormat($f, $d, $z = null) { return false; }
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::createFromFormat($f, $d, $z = null) should either be compatible with DateTime::createFromFormat(string $format, string $datetime, ?DateTimeZone $timezone = null): DateTime|false, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_throw_handler() {
    check(
        r###"set_error_handler(function ($code, $message) { throw new Exception($message); });
try {
    class C extends ArrayObject {
        public function count() {}
        public function getFlags() {}
    }
} catch (Exception $e) {
    printf("%s: %s\n", $e::class, $e->getMessage());
}
var_dump(class_exists("C"));"###,
        r###"Exception: Return type of C::count() should either be compatible with ArrayObject::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice
bool(true)"###,
        0,
    );
}

#[test]
fn d_trait_method() {
    check(
        r###"trait T {
    function count() { return 1; }
}
class A implements Countable {
    use T;
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::count() should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_uncaught_handler() {
    check(
        r###"set_error_handler(function ($code, $message) { throw new Exception($message); });
$x = new class extends DateTime {
    function getTimezone() {}
};
echo "unreached\n";"###,
        r###"Fatal error: Uncaught Exception: Return type of DateTime@anonymous::getTimezone() should either be compatible with DateTime::getTimezone(): DateTimeZone|false, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code:1
Stack trace:
#0 Command line code(2): {closure:Command line code:1}(8192, 'Return type of ...', 'Command line co...', 3)
#1 {main}
  thrown in Command line code on line 1"###,
        255,
    );
}

#[test]
fn d_wrong() {
    check(
        r###"class A implements Countable {
    function count(): string { return "1"; }
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::count(): string should either be compatible with Countable::count(): int, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn d_zt_early() {
    check(
        r###"class Test extends SplObjectStorage {
    function valid() {}
}
echo "ok\n";"###,
        r###"Deprecated: Return type of Test::valid() should either be compatible with SplObjectStorage::valid(): bool, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2
ok"###,
        0,
    );
}

#[test]
fn dneg_attr_trait() {
    check(
        r###"trait T {
    #[\ReturnTypeWillChange]
    function count() { return 1; }
}
class A implements Countable {
    use T;
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn dneg_attr() {
    check(
        r###"class A implements Countable {
    #[\ReturnTypeWillChange]
    function count() { return 1; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn dneg_closure_fromcallable() {
    check(
        r###"class F extends FilterIterator {
    function accept(): bool { return true; }
}
foreach (new F(new ArrayIterator([1])) as $v) echo $v, "\n";"###,
        r###"1"###,
        0,
    );
}

#[test]
fn dneg_ctor() {
    check(
        r###"class A extends ArrayObject {
    function __construct() { parent::__construct([]); }
}
echo count(new A), "\n";"###,
        r###"0"###,
        0,
    );
}

#[test]
fn dneg_enum_iface() {
    check(
        r###"enum E: int implements JsonSerializable {
    case A = 1;
    function jsonSerialize(): mixed { return 1; }
}
echo json_encode(E::A), "\n";"###,
        r###"1"###,
        0,
    );
}

#[test]
fn dneg_exception_sub() {
    check(
        r###"class MyE extends RuntimeException {}
class MyE2 extends MyE {
    function __construct($m) { parent::__construct($m); }
}
echo (new MyE2("x"))->getMessage(), "\n";"###,
        r###"x"###,
        0,
    );
}

#[test]
fn dneg_narrow() {
    check(
        r###"class A implements IteratorAggregate {
    function getIterator(): ArrayIterator { return new ArrayIterator([]); }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn dneg_never_ok() {
    check(
        r###"class A implements Iterator {
    function current(): never { throw new Exception("x"); }
    function key(): mixed { return 1; }
    function next(): void {}
    function rewind(): void {}
    function valid(): bool { return false; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn dneg_no_internal() {
    check(
        r###"class A {
    function count() { return 1; }
}
class B extends A {
    function count() { return 2; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn dneg_not_overriding() {
    check(
        r###"class A extends ArrayObject {
    function mine() { return 1; }
}
echo (new A)->mine(), "\n";"###,
        r###"1"###,
        0,
    );
}

#[test]
fn dneg_ok() {
    check(
        r###"class A implements Countable {
    function count(): int { return 1; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn dneg_spl_many() {
    check(
        r###"$a = new ArrayObject([1, 2]);
$it = new LimitIterator(new ArrayIterator([1, 2, 3]), 1);
foreach ($it as $v) echo $v;
echo count($a), "\n";
$h = new SplMinHeap; $h->insert(2); echo $h->top(), "\n";"###,
        r###"232
2"###,
        0,
    );
}

#[test]
fn dneg_static_ok() {
    check(
        r###"class A extends DateTimeImmutable {
    function setTime(int $h, int $m, int $s = 0, int $u = 0): static { return $this; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn dneg_tostring() {
    check(
        r###"class A extends Exception {
    function __toString(): string { return ""; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn dneg_user_mid() {
    check(
        r###"class A extends ArrayIterator {
    function current(): mixed { return 1; }
}
class B extends A {
    function current(): int { return 2; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn e_abstract_left_after_notice() {
    check(
        r###"class A implements Iterator {
    function current() {}
}
echo "ok\n";"###,
        r###"Deprecated: Return type of A::current() should either be compatible with Iterator::current(): mixed, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2

Fatal error: Class A contains 4 abstract methods and must therefore be declared abstract or implement the remaining methods (Iterator::next, Iterator::key, Iterator::valid, ...) in Command line code on line 1
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_anon() {
    check(
        r###"$o = new class implements Countable {
    function count(int $x): int { return 1; }
};
echo "ok\n";"###,
        r###"Fatal error: Declaration of Countable@anonymous::count(int $x): int must be compatible with Countable::count(): int in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_byref_added() {
    check(
        r###"class A extends ArrayObject {
    function append(&$v): void {}
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::append(&$v): void must be compatible with ArrayObject::append(mixed $value): void in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_catchable() {
    check(
        r###"try {
    eval('class A implements Countable { function count($x): int { return 1; } }');
} catch (Error $e) {
    echo get_class($e), "\n";
}
echo "after\n";"###,
        r###"Fatal error: Declaration of A::count($x): int must be compatible with Countable::count(): int in Command line code(2) : eval()'d code on line 1
Stack trace:
#0 Command line code(2): eval()
#1 {main}"###,
        255,
    );
}

#[test]
fn e_cond() {
    check(
        r###"if (true) {
    class A implements Countable {
        function count($x): int { return 1; }
    }
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::count($x): int must be compatible with Countable::count(): int in Command line code on line 3
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_extra_required() {
    check(
        r###"class A implements Countable {
    function count($x): int { return 1; }
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::count($x): int must be compatible with Countable::count(): int in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_fatal_then_notice() {
    check(
        r###"class A extends ArrayObject {
    function offsetSet() {}
    function count() {}
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::offsetSet() must be compatible with ArrayObject::offsetSet(mixed $key, mixed $value): void in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_final_method() {
    check(
        r###"class A extends Exception {
    function getMessage(): string { return ""; }
}
echo "ok\n";"###,
        r###"Fatal error: Cannot override final method Exception::getMessage() in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_iface_ctor() {
    check(
        r###"class A extends ArrayIterator {
    function current(int $x): mixed { return 1; }
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::current(int $x): mixed must be compatible with ArrayIterator::current(): mixed in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_non_static_to_static() {
    check(
        r###"class A extends ArrayObject {
    static function count(): int { return 1; }
}
echo "ok\n";"###,
        r###"Fatal error: Cannot make non static method ArrayObject::count() static in class A in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_notice_then_fatal() {
    check(
        r###"class A extends ArrayObject {
    function count() {}
    function offsetSet() {}
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::offsetSet() must be compatible with ArrayObject::offsetSet(mixed $key, mixed $value): void in Command line code on line 3
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_param_count_ext() {
    check(
        r###"class A extends ArrayObject {
    function offsetSet($k): void {}
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::offsetSet($k): void must be compatible with ArrayObject::offsetSet(mixed $key, mixed $value): void in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_param_count() {
    check(
        r###"class A implements ArrayAccess {
    function offsetGet($k): mixed { return 1; }
    function offsetSet(): void {}
    function offsetExists($k): bool { return true; }
    function offsetUnset($k): void {}
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::offsetSet(): void must be compatible with ArrayAccess::offsetSet(mixed $offset, mixed $value): void in Command line code on line 3
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_param_type() {
    check(
        r###"class A implements ArrayAccess {
    function offsetGet(int $k): mixed { return 1; }
    function offsetSet($k, $v): void {}
    function offsetExists($k): bool { return true; }
    function offsetUnset($k): void {}
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::offsetGet(int $k): mixed must be compatible with ArrayAccess::offsetGet(mixed $offset): mixed in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_real_return_missing() {
    check(
        r###"class A extends DateTime {
    function __unserialize(array $d) {}
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::__unserialize(array $d) must be compatible with DateTime::__unserialize(array $data): void in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_real_return_wrong() {
    check(
        r###"class A extends DateTimeImmutable {
    public static function createFromInterface(DateTimeInterface $object): int { return 1; }
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of A::createFromInterface(DateTimeInterface $object): int must be compatible with DateTimeImmutable::createFromInterface(DateTimeInterface $object): DateTimeImmutable in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_static_mismatch() {
    check(
        r###"class A extends DateTime {
    function createFromFormat($f, $d, $z = null): DateTime|false { return false; }
}
echo "ok\n";"###,
        r###"Fatal error: Cannot make static method DateTime::createFromFormat() non static in class A in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_unknown_class() {
    check(
        r###"class Test extends SplObjectStorage {
    function valid() {}
    function current(): Unknown {}
}
echo "ok\n";"###,
        r###"Deprecated: Return type of Test::valid() should either be compatible with SplObjectStorage::valid(): bool, or the #[\ReturnTypeWillChange] attribute should be used to temporarily suppress the notice in Command line code on line 2

Fatal error: Could not check compatibility between Test::current(): Unknown and SplObjectStorage::current(): object, because class Unknown is not available in Command line code on line 3
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_unknown_param() {
    check(
        r###"class Test extends ArrayObject {
    function append(Unknown $v): void {}
}
echo "ok\n";"###,
        r###"Fatal error: Declaration of Test::append(Unknown $v): void must be compatible with ArrayObject::append(mixed $value): void in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn e_visibility() {
    check(
        r###"class A extends ArrayObject {
    protected function count(): int { return 1; }
}
echo "ok\n";"###,
        r###"Fatal error: Access level to A::count() must be public (as in class ArrayObject) in Command line code on line 2
Stack trace:
#0 {main}"###,
        255,
    );
}

#[test]
fn eneg_ctor_exception() {
    check(
        r###"class E extends Exception {
    function __construct(array $ctx) { parent::__construct("m"); }
}
echo (new E([]))->getMessage(), "\n";"###,
        r###"m"###,
        0,
    );
}

#[test]
fn eneg_ctor_free() {
    check(
        r###"class A extends ArrayObject {
    function __construct(string $a, int $b) { parent::__construct([$a, $b]); }
}
echo count(new A("x", 1)), "\n";"###,
        r###"2"###,
        0,
    );
}

#[test]
fn eneg_datetime_subclass() {
    check(
        r###"class A extends DateTime {
    function format(string $f): string { return "x"; }
    function setTimezone(DateTimeZone $tz): static { return $this; }
}
echo (new A)->format("Y"), "\n";"###,
        r###"x"###,
        0,
    );
}

#[test]
fn eneg_extra_optional() {
    check(
        r###"class A implements Countable {
    function count($mode = 0, ...$rest): int { return 1; }
}
echo count(new A), "\n";"###,
        r###"1"###,
        0,
    );
}

#[test]
fn eneg_filter_iter() {
    check(
        r###"class F extends FilterIterator {
    function accept(): bool { return true; }
}
foreach (new F(new ArrayIterator([1])) as $v) echo $v, "\n";"###,
        r###"1"###,
        0,
    );
}

#[test]
fn eneg_iterator_typed() {
    check(
        r###"class A implements Iterator {
    function current(): mixed { return 1; }
    function key(): mixed { return 1; }
    function next(): void {}
    function rewind(): void {}
    function valid(): bool { return false; }
}
foreach (new A as $v) {}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn eneg_json_stringable() {
    check(
        r###"class A implements JsonSerializable, Stringable {
    function jsonSerialize(): array { return []; }
    function __toString(): string { return ""; }
}
echo json_encode(new A), "\n";"###,
        r###"[]"###,
        0,
    );
}

#[test]
fn eneg_narrower_return() {
    check(
        r###"class A extends ArrayObject {
    function getIterator(): ArrayIterator { return new ArrayIterator([]); }
    function count(): int { return 0; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn eneg_private_same_name() {
    check(
        r###"class A extends ArrayObject {
    private function mine(int $a) {}
}
class B extends A {
    function mine() { return 1; }
}
echo (new B)->mine(), "\n";"###,
        r###"1"###,
        0,
    );
}

#[test]
fn eneg_recursive_iter() {
    check(
        r###"class R extends RecursiveArrayIterator {
    function getChildren(): ?RecursiveArrayIterator { return null; }
    function hasChildren(): bool { return false; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn eneg_rtwc_with_params_ok() {
    check(
        r###"class A extends ArrayObject {
    #[\ReturnTypeWillChange]
    function offsetGet($key) { return 1; }
    #[\ReturnTypeWillChange]
    function offsetSet($key, $value) {}
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn eneg_serializable_magic() {
    check(
        r###"class A extends ArrayObject {
    function __serialize(): array { return []; }
    function __unserialize(array $data): void {}
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn eneg_session_handler() {
    check(
        r###"class H implements SessionHandlerInterface {
    function open(string $p, string $n): bool { return true; }
    function close(): bool { return true; }
    function read(string $id): string|false { return ""; }
    function write(string $id, string $d): bool { return true; }
    function destroy(string $id): bool { return true; }
    function gc(int $m): int|false { return 0; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn eneg_spl_heap() {
    check(
        r###"class H extends SplHeap {
    protected function compare(mixed $a, mixed $b): int { return $a <=> $b; }
}
$h = new H; $h->insert(1); echo $h->top(), "\n";"###,
        r###"1"###,
        0,
    );
}

#[test]
fn eneg_spl_storage() {
    check(
        r###"class S extends SplObjectStorage {
    function getHash(object $o): string { return spl_object_hash($o); }
}
$s = new S; $s[new stdClass] = 1; echo count($s), "\n";"###,
        r###"1"###,
        0,
    );
}

#[test]
fn eneg_static_return() {
    check(
        r###"class A extends DateTimeImmutable {
    function modify(string $m): static { return $this; }
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn eneg_throwable_user() {
    check(
        r###"class MyT extends Exception implements Throwable {}
class MyE extends ErrorException {
    function __construct() { parent::__construct("x", 0, 1, "f", 2); }
}
echo (new MyE)->getLine(), "\n";"###,
        r###"2"###,
        0,
    );
}

#[test]
fn eneg_widen_param() {
    check(
        r###"class A implements ArrayAccess {
    function offsetGet($k): mixed { return 1; }
    function offsetSet($k, $v): void {}
    function offsetExists(mixed $k): bool { return true; }
    function offsetUnset($k): void {}
}
echo "ok\n";"###,
        r###"ok"###,
        0,
    );
}

#[test]
fn f_array_still() {
    check(
        r###"$a = [1, 2, 3]; var_dump(next($a), key($a), end($a), prev($a), reset($a), current($a));"###,
        r###"int(2)
int(1)
int(3)
int(2)
int(1)
int(1)"###,
        0,
    );
}

#[test]
fn f_arrayiterator() {
    check(
        r###"$o = new ArrayIterator(["a" => 1, "b" => 2]);
var_dump(current($o), next($o), key($o));"###,
        r###"Deprecated: current(): Calling current() on an object is deprecated in Command line code on line 2

Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2
bool(false)
bool(false)
NULL"###,
        0,
    );
}

#[test]
fn f_arrayobject() {
    check(
        r###"$o = new ArrayObject([1, 2, 3]);
var_dump(reset($o), current($o), key($o), end($o));"###,
        r###"Deprecated: reset(): Calling reset() on an object is deprecated in Command line code on line 2

Deprecated: current(): Calling current() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2

Deprecated: end(): Calling end() on an object is deprecated in Command line code on line 2
bool(false)
bool(false)
NULL
bool(false)"###,
        0,
    );
}

#[test]
fn f_closure_obj() {
    check(
        r###"$f = function () {}; var_dump(reset($f), key($f));"###,
        r###"Deprecated: reset(): Calling reset() on an object is deprecated in Command line code on line 1

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 1
bool(false)
NULL"###,
        0,
    );
}

#[test]
fn f_dynamic_added() {
    check(
        r###"$o = new stdClass; $o->a = 1; next($o); $o->b = 2; var_dump(current($o), key($o)); var_dump(next($o));"###,
        r###"Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 1

Deprecated: current(): Calling current() on an object is deprecated in Command line code on line 1

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 1
int(2)
string(1) "b"

Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 1
bool(false)"###,
        0,
    );
}

#[test]
fn f_empty_obj() {
    check(
        r###"$o = new stdClass; var_dump(reset($o), current($o), key($o), end($o), next($o), prev($o));"###,
        r###"Deprecated: reset(): Calling reset() on an object is deprecated in Command line code on line 1

Deprecated: current(): Calling current() on an object is deprecated in Command line code on line 1

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 1

Deprecated: end(): Calling end() on an object is deprecated in Command line code on line 1

Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 1

Deprecated: prev(): Calling prev() on an object is deprecated in Command line code on line 1
bool(false)
bool(false)
NULL
bool(false)
bool(false)
bool(false)"###,
        0,
    );
}

#[test]
fn f_enum_obj() {
    check(
        r###"enum E { case A; }
$e = E::A; var_dump(current($e), key($e));"###,
        r###"Deprecated: current(): Calling current() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2
string(1) "A"
string(4) "name""###,
        0,
    );
}

#[test]
fn f_handler() {
    check(
        r###"set_error_handler(function ($n, $s) { echo "H:$n:$s\n"; });
$o = (object)["a" => 1]; var_dump(reset($o), key($o));"###,
        r###"H:8192:reset(): Calling reset() on an object is deprecated
H:8192:key(): Calling key() on an object is deprecated
int(1)
string(1) "a""###,
        0,
    );
}

#[test]
fn f_hooks_obj() {
    check(
        r###"class A { public $p { get => 5; } public $q = 1; }
$a = new A; var_dump(reset($a), key($a), next($a), key($a));"###,
        r###"Deprecated: reset(): Calling reset() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2

Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2
int(1)
string(1) "q"
bool(false)
NULL"###,
        0,
    );
}

#[test]
fn f_not_object() {
    check(
        r###"$i = 5; try { var_dump(reset($i)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
$s = "x"; try { var_dump(next($s)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
$n = null; try { var_dump(current($n)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"###,
        r###"reset(): Argument #1 ($array) must be of type array, int given
next(): Argument #1 ($array) must be of type array, string given
current(): Argument #1 ($array) must be of type array, null given"###,
        0,
    );
}

#[test]
fn f_pos_alias() {
    check(
        r###"$o = (object)["k" => "v"]; var_dump(pos($o));"###,
        r###"Deprecated: pos(): Calling pos() on an object is deprecated in Command line code on line 1
string(1) "v""###,
        0,
    );
}

#[test]
fn f_strict() {
    check(
        r###"declare(strict_types=1);
$o = (object)["a" => 1]; var_dump(reset($o));"###,
        r###"Deprecated: reset(): Calling reset() on an object is deprecated in Command line code on line 2
int(1)"###,
        0,
    );
}

#[test]
fn f_typed_uninit() {
    check(
        r###"class A { public int $x; public $y = 2; }
$a = new A; var_dump(reset($a), key($a), next($a));"###,
        r###"Deprecated: reset(): Calling reset() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2

Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 2
int(2)
string(1) "y"
bool(false)"###,
        0,
    );
}

#[test]
fn f_walk() {
    check(
        r###"$o = new stdClass; $o->a = 1; $o->b = 2; $o->c = 3;
var_dump(current($o), key($o), next($o), key($o), next($o), next($o), key($o), reset($o), end($o), prev($o), key($o));"###,
        r###"Deprecated: current(): Calling current() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2

Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2

Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 2

Deprecated: next(): Calling next() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2

Deprecated: reset(): Calling reset() on an object is deprecated in Command line code on line 2

Deprecated: end(): Calling end() on an object is deprecated in Command line code on line 2

Deprecated: prev(): Calling prev() on an object is deprecated in Command line code on line 2

Deprecated: key(): Calling key() on an object is deprecated in Command line code on line 2
int(1)
string(1) "a"
int(2)
string(1) "b"
int(3)
bool(false)
NULL
int(1)
int(3)
int(2)
string(1) "b""###,
        0,
    );
}

#[test]
fn g_implicit_null() {
    check(
        r###"interface X {}
interface Y {}
function a(X&Y $x = null) {}
function b(int $x = null) {}
function c(int|string $x = null) {}
function d(X $x = null) {}
foreach (["a", "b", "c", "d"] as $n) {
    $t = (new ReflectionFunction($n))->getParameters()[0]->getType();
    echo $n, ": ", get_class($t), " ", $t, " ", var_export($t->allowsNull(), true), "\n";
}"###,
        r###"Deprecated: a(): Implicitly marking parameter $x as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 3

Deprecated: b(): Implicitly marking parameter $x as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 4

Deprecated: c(): Implicitly marking parameter $x as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 5

Deprecated: d(): Implicitly marking parameter $x as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 6
a: ReflectionUnionType (X&Y)|null true
b: ReflectionNamedType ?int true
c: ReflectionUnionType string|int|null true
d: ReflectionNamedType ?X true"###,
        0,
    );
}

#[test]
fn g_iterable_forms() {
    check(
        r###"interface X {}
function a(iterable $x) {}
function b(?iterable $x) {}
function c(iterable|int $x) {}
function d(iterable|null $x) {}
function e(X|iterable $x) {}
function f(): iterable {}
foreach (["a", "b", "c", "d", "e", "f"] as $n) {
    $r = new ReflectionFunction($n);
    $t = $n === "f" ? $r->getReturnType() : $r->getParameters()[0]->getType();
    echo $n, ": ", get_class($t), " ", $t, " ", var_export($t->allowsNull(), true);
    if ($t instanceof ReflectionNamedType) echo " ", $t->getName(), " ", var_export($t->isBuiltin(), true);
    else foreach ($t->getTypes() as $m) echo " [", get_class($m), " ", $m, "]";
    echo "\n";
}"###,
        r###"a: ReflectionNamedType iterable false iterable true
b: ReflectionNamedType ?iterable true iterable true
c: ReflectionUnionType Traversable|array|int false [ReflectionNamedType Traversable] [ReflectionNamedType array] [ReflectionNamedType int]
d: ReflectionUnionType Traversable|array|null true [ReflectionNamedType Traversable] [ReflectionNamedType array] [ReflectionNamedType null]
e: ReflectionUnionType X|Traversable|array false [ReflectionNamedType X] [ReflectionNamedType Traversable] [ReflectionNamedType array]
f: ReflectionNamedType iterable false iterable true"###,
        0,
    );
}

#[test]
fn g_nullable_forms() {
    check(
        r###"interface X {}
interface Y {}
class C {
    public ?int $a;
    public int|null $b;
    public X|Y|null $c;
    public (X&Y)|null $d;
    public (X&Y)|int $e;
    public null|string $f;
    public mixed $g;
    public ?X $h;
    public X|null $i;
    public int|string|null $j;
    public false|null $k;
}
foreach ((new ReflectionClass("C"))->getProperties() as $p) {
    $t = $p->getType();
    echo $p->getName(), ": ", get_class($t), " ", $t, " ", var_export($t->allowsNull(), true);
    if (!($t instanceof ReflectionNamedType)) foreach ($t->getTypes() as $m) echo " [", get_class($m), " ", $m, " ", var_export($m->allowsNull(), true), "]";
    echo "\n";
}"###,
        r###"a: ReflectionNamedType ?int true
b: ReflectionNamedType ?int true
c: ReflectionUnionType X|Y|null true [ReflectionNamedType X false] [ReflectionNamedType Y false] [ReflectionNamedType null true]
d: ReflectionUnionType (X&Y)|null true [ReflectionIntersectionType X&Y false] [ReflectionNamedType null true]
e: ReflectionUnionType (X&Y)|int false [ReflectionIntersectionType X&Y false] [ReflectionNamedType int false]
f: ReflectionNamedType ?string true
g: ReflectionNamedType mixed true
h: ReflectionNamedType ?X true
i: ReflectionNamedType ?X true
j: ReflectionUnionType string|int|null true [ReflectionNamedType string false] [ReflectionNamedType int false] [ReflectionNamedType null true]
k: ReflectionNamedType ?false true"###,
        0,
    );
}

#[test]
fn g_return_forms() {
    check(
        r###"interface X {}
interface Y {}
class C {
    function a(): static {}
    function b(): ?static {}
    function c(): never {}
    function d(): void {}
    function e(): (X&Y)|null {}
    function f(): self|array {}
    function g(): true {}
    function h(): null {}
}
foreach ((new ReflectionClass("C"))->getMethods() as $m) {
    $t = $m->getReturnType();
    echo $m->getName(), ": ", get_class($t), " ", $t, " ", var_export($t->allowsNull(), true), "\n";
}"###,
        r###"a: ReflectionNamedType static false
b: ReflectionNamedType ?static true
c: ReflectionNamedType never false
d: ReflectionNamedType void false
e: ReflectionUnionType (X&Y)|null true
f: ReflectionUnionType C|array false
g: ReflectionNamedType true false
h: ReflectionNamedType null true"###,
        0,
    );
}

#[test]
fn g_union_order() {
    check(
        r###"interface X {}
class C {
    public string|int|X|array|bool|float|null $a;
    public false|X|iterable $b;
    public X|string|null $c = null;
}
foreach ((new ReflectionClass("C"))->getProperties() as $p) {
    $t = $p->getType(); echo $p->getName(), ": ", $t;
    foreach ($t->getTypes() as $m) echo " [", $m, "]";
    echo "\n";
}"###,
        r###"a: X|array|string|int|float|bool|null [X] [array] [string] [int] [float] [bool] [null]
b: X|Traversable|array|false [X] [Traversable] [array] [false]
c: X|string|null [X] [string] [null]"###,
        0,
    );
}

#[test]
fn b_api_basic() {
    check(
        r###"function dm($c, $m) {
    $r = new ReflectionMethod($c, $m);
    echo "$c::$m ret=", var_export($r->hasReturnType(), true), ":", $r->getReturnType(), " tent=", var_export($r->hasTentativeReturnType(), true), ":", $r->getTentativeReturnType();
    foreach ($r->getParameters() as $p) echo " | ", $p->hasType() ? $p->getType() : "-", " $", $p->getName(), $p->isOptional() ? "?" : "", $p->allowsNull() ? " n" : "";
    echo "\n";
}
dm("Countable", "count"); dm("ArrayObject", "__construct"); dm("ArrayObject", "offsetGet"); dm("Exception", "getMessage"); dm("DateTimeZone", "listIdentifiers"); dm("Iterator", "current"); dm("ArrayAccess", "offsetSet"); dm("DateTime", "format"); dm("SplObjectStorage", "offsetExists"); dm("IteratorAggregate", "getIterator"); dm("Stringable", "__toString"); dm("DateTimeImmutable", "setTime");"###,
        r###"Countable::count ret=false: tent=true:int
ArrayObject::__construct ret=false: tent=false: | object|array $array? | int $flags? | string $iteratorClass?
ArrayObject::offsetGet ret=false: tent=true:mixed | mixed $key n
Exception::getMessage ret=true:string tent=false:
DateTimeZone::listIdentifiers ret=false: tent=true:array | int $timezoneGroup? | ?string $countryCode? n
Iterator::current ret=false: tent=true:mixed
ArrayAccess::offsetSet ret=false: tent=true:void | mixed $offset n | mixed $value n
DateTime::format ret=false: tent=true:string | string $format
SplObjectStorage::offsetExists ret=false: tent=true:bool | - $object n
IteratorAggregate::getIterator ret=false: tent=true:Traversable
Stringable::__toString ret=true:string tent=false:
DateTimeImmutable::setTime ret=false: tent=true:DateTimeImmutable | int $hour | int $minute | int $second? | int $microsecond?"###,
        0,
    );
}

#[test]
fn b_api_inherited() {
    check(
        r###"function dm($c, $m) {
    $r = new ReflectionMethod($c, $m);
    echo "$c::$m ret=", var_export($r->hasReturnType(), true), ":", $r->getReturnType(), " tent=", var_export($r->hasTentativeReturnType(), true), ":", $r->getTentativeReturnType();
    foreach ($r->getParameters() as $p) echo " | ", $p->hasType() ? $p->getType() : "-", " $", $p->getName(), $p->isOptional() ? "?" : "", $p->allowsNull() ? " n" : "";
    echo "\n";
}
class A extends ArrayObject {}
class B extends ArrayObject { function count(): int { return 0; } }
dm("A", "count"); dm("B", "count"); dm("A", "offsetSet");"###,
        r###"A::count ret=false: tent=true:int
B::count ret=true:int tent=false:
A::offsetSet ret=false: tent=true:void | mixed $key n | mixed $value n"###,
        0,
    );
}

#[test]
fn b_str_countable() {
    check(
        r###"echo new ReflectionMethod("Countable", "count");"###,
        r###"Method [ <internal:Core> abstract public method count ] {

  - Parameters [0] {
  }
  - Tentative return [ int ]
}"###,
        0,
    );
}

#[test]
fn b_str_ctor() {
    check(
        r###"echo new ReflectionMethod("ArrayObject", "__construct");"###,
        r###"Method [ <internal:SPL, ctor> public method __construct ] {

  - Parameters [3] {
    Parameter #0 [ <optional> object|array $array = [] ]
    Parameter #1 [ <optional> int $flags = 0 ]
    Parameter #2 [ <optional> string $iteratorClass = ArrayIterator::class ]
  }
}"###,
        0,
    );
}

#[test]
fn b_str_overwrites() {
    check(
        r###"echo new ReflectionMethod("FilesystemIterator", "current");"###,
        r###"Method [ <internal:SPL, overwrites DirectoryIterator, prototype Iterator> public method current ] {

  - Parameters [0] {
  }
  - Tentative return [ SplFileInfo|FilesystemIterator|string ]
}"###,
        0,
    );
}

#[test]
fn b_str_param() {
    check(
        r###"echo (new ReflectionMethod("ArrayObject", "__construct"))->getParameters()[1], "\n", (new ReflectionMethod("DateTime", "setTime"))->getParameters()[0], "\n";"###,
        r###"Parameter #1 [ <optional> int $flags = 0 ]
Parameter #0 [ <required> int $hour ]"###,
        0,
    );
}

#[test]
fn b_str_static() {
    check(
        r###"echo new ReflectionMethod("DateTimeZone", "listIdentifiers");"###,
        r###"Method [ <internal:date> static public method listIdentifiers ] {

  - Parameters [2] {
    Parameter #0 [ <optional> int $timezoneGroup = DateTimeZone::ALL ]
    Parameter #1 [ <optional> ?string $countryCode = null ]
  }
  - Tentative return [ array ]
}"###,
        0,
    );
}

#[test]
fn b_type_objects() {
    check(
        r###"$r = new ReflectionMethod("DateTime", "createFromFormat");
$t = $r->getTentativeReturnType(); echo get_class($t), " ", $t, " ", var_export($t->allowsNull(), true), "\n";
foreach ($t->getTypes() as $m) echo get_class($m), " ", $m, " ", var_export($m->isBuiltin(), true), "\n";
$t = (new ReflectionMethod("Countable", "count"))->getTentativeReturnType(); echo get_class($t), " ", $t->getName(), " ", var_export($t->isBuiltin(), true), "\n";
$p = (new ReflectionMethod("DateTime", "createFromFormat"))->getParameters()[2]; $t = $p->getType(); echo get_class($t), " ", $t, " ", var_export($t->allowsNull(), true), " ", var_export($t->isBuiltin(), true), "\n";"###,
        r###"ReflectionUnionType DateTime|false false
ReflectionNamedType DateTime false
ReflectionNamedType false true
ReflectionNamedType int true
ReflectionNamedType ?DateTimeZone true false"###,
        0,
    );
}

#[test]
fn b_user_override_type() {
    check(
        r###"class A extends ArrayObject { function count(): int { return 1; } #[\ReturnTypeWillChange] function offsetGet($k) { return 1; } }
$m = new ReflectionMethod("A", "count"); var_dump($m->hasReturnType(), (string)$m->getReturnType(), $m->hasTentativeReturnType());
$m = new ReflectionMethod("A", "offsetGet"); var_dump($m->hasReturnType(), $m->hasTentativeReturnType(), $m->getParameters()[0]->hasType());"###,
        r###"bool(true)
string(3) "int"
bool(false)
bool(false)
bool(false)
bool(false)"###,
        0,
    );
}

#[test]
fn c_func_ext() {
    check(
        r###"foreach (["strlen", "array_map", "preg_match", "json_encode", "mb_strlen", "ctype_digit", "spl_object_id", "date"] as $f) { $r = new ReflectionFunction($f); echo $f, " ", var_export($r->getExtensionName(), true), "\n"; }
function uf() {}
var_dump((new ReflectionFunction("uf"))->getExtensionName());"###,
        r###"strlen 'Core'
array_map 'standard'
preg_match 'pcre'
json_encode 'json'
mb_strlen 'mbstring'
ctype_digit 'ctype'
spl_object_id 'SPL'
date 'date'
bool(false)"###,
        0,
    );
}

#[test]
fn c_method_ext() {
    check(
        r###"foreach ([["ArrayObject", "count"], ["Countable", "count"], ["DateTime", "format"], ["Exception", "getMessage"]] as [$c, $m]) { $r = new ReflectionMethod($c, $m); echo "$c::$m ", var_export($r->getExtensionName(), true), " ", $r->getExtension() ? $r->getExtension()->getName() : "-", "\n"; }
class U { function f() {} }
$r = new ReflectionMethod("U", "f"); var_dump($r->getExtensionName(), $r->getExtension());
$r = new ReflectionClass("U"); var_dump($r->getExtensionName(), $r->getExtension());"###,
        r###"ArrayObject::count 'SPL' SPL
Countable::count 'Core' Core
DateTime::format 'date' date
Exception::getMessage 'Core' Core
bool(false)
NULL
bool(false)
NULL"###,
        0,
    );
}

#[test]
fn c_str_const_prop() {
    check(
        r###"echo strtok((string)new ReflectionClassConstant("DateTimeInterface", "ATOM"), "\n"), "\n";"###,
        r###"Constant [ public string ATOM ] { Y-m-d\TH:i:sP }"###,
        0,
    );
}

#[test]
fn c_str_func() {
    check(
        r###"echo new ReflectionFunction("strlen"); echo new ReflectionFunction("preg_match");"###,
        r###"Function [ <internal:Core> function strlen ] {

  - Parameters [1] {
    Parameter #0 [ <required> string $string ]
  }
  - Return [ int ]
}
Function [ <internal:pcre> function preg_match ] {

  - Parameters [5] {
    Parameter #0 [ <required> string $pattern ]
    Parameter #1 [ <required> string $subject ]
    Parameter #2 [ <optional> &$matches = null ]
    Parameter #3 [ <optional> int $flags = 0 ]
    Parameter #4 [ <optional> int $offset = 0 ]
  }
  - Return [ int|false ]
}"###,
        0,
    );
}

#[test]
fn c_str_method_head() {
    check(
        r###"foreach ([["Countable", "count"], ["ArrayObject", "__construct"], ["DateTimeZone", "listIdentifiers"], ["FilesystemIterator", "current"], ["Exception", "__toString"]] as [$c, $m]) echo strtok((string)new ReflectionMethod($c, $m), "\n"), "\n";"###,
        r###"Method [ <internal:Core> abstract public method count ] {
Method [ <internal:SPL, ctor> public method __construct ] {
Method [ <internal:date> static public method listIdentifiers ] {
Method [ <internal:SPL, overwrites DirectoryIterator, prototype Iterator> public method current ] {
Method [ <internal:Core, prototype Stringable> public method __toString ] {"###,
        0,
    );
}

#[test]
fn bcneg_internal_call() {
    check(
        r###"$a = new ArrayObject([3, 1, 2]); $a->uasort(fn($x, $y) => $x <=> $y); echo implode(",", (array)$a), " ", count($a), "\n";
$d = new DateTime("2020-01-02 03:04:05", new DateTimeZone("UTC")); echo $d->format("Y-m-d"), "\n";"###,
        r###"1,2,3 3
2020-01-02"###,
        0,
    );
}

#[test]
fn bcneg_invoke_internal() {
    check(
        r###"$m = new ReflectionMethod("ArrayObject", "count"); echo $m->invoke(new ArrayObject([1, 2])), "\n";
$m = new ReflectionMethod("DateTime", "format"); echo $m->invokeArgs(new DateTime("2020-01-02", new DateTimeZone("UTC")), ["Y"]), "\n";"###,
        r###"2
2020"###,
        0,
    );
}

#[test]
fn bcneg_user_class() {
    check(
        r###"class A { const X = 1; public int $p = 1; function m(int $a = 1): static { return $this; } }
echo new ReflectionClass("A");"###,
        r###"Class [ <user> class A ] {
  @@ Command line code 1-1

  - Constants [1] {
    Constant [ public int X ] { 1 }
  }

  - Static properties [0] {
  }

  - Static methods [0] {
  }

  - Properties [1] {
    Property [ public int $p = 1 ]
  }

  - Methods [1] {
    Method [ <user> public method m ] {
      @@ Command line code 1 - 1

      - Parameters [1] {
        Parameter #0 [ <optional> int $a = 1 ]
      }
      - Return [ static ]
    }
  }
}"###,
        0,
    );
}

#[test]
fn bcneg_user_fn() {
    check(
        r###"function f(int $a, $b = 5): ?string { return null; }
echo new ReflectionFunction("f");"###,
        r###"Function [ <user> function f ] {
  @@ Command line code 1 - 1

  - Parameters [2] {
    Parameter #0 [ <required> int $a ]
    Parameter #1 [ <optional> $b = 5 ]
  }
  - Return [ ?string ]
}"###,
        0,
    );
}

#[test]
fn bcneg_user_method_api() {
    check(
        r###"class A { function m(?int $a, string ...$r): array|false { return []; } }
$m = new ReflectionMethod("A", "m"); var_dump($m->hasReturnType(), (string)$m->getReturnType(), $m->hasTentativeReturnType(), $m->getTentativeReturnType());
foreach ($m->getParameters() as $p) echo $p, "\n";"###,
        r###"bool(true)
string(11) "array|false"
bool(false)
NULL
Parameter #0 [ <required> ?int $a ]
Parameter #1 [ <optional> string ...$r ]"###,
        0,
    );
}
