<?php
// S-195 lot 23 — ext/zend_test (php-src ext/zend_test/test.stub.php + test.c), hoisted only on request.
interface _ZendTestInterface { public const DUMMY = 0; }
class _ZendTestClass implements _ZendTestInterface {
    public const mixed TYPED_CLASS_CONST1 = [];
    public const int|array TYPED_CLASS_CONST2 = 42;
    public const int|string TYPED_CLASS_CONST3 = 1;
    #[\Deprecated]
    public const int ZEND_TEST_DEPRECATED = 42;
    #[\Deprecated(message: "custom message")]
    public const int ZEND_TEST_DEPRECATED_ATTR = 42;
    public static $_StaticProp;
    public static int $staticIntProp = 123;
    public int $intProp = 123;
    public ?stdClass $classProp = null;
    public stdClass|Iterator|null $classUnionProp = null;
    public Traversable&Countable $classIntersectionProp;
    public readonly int $readonlyProp;
    public final int $finalProp;
    public Iterator|(Traversable&Countable) $dnfProperty;
    public static function is_object(): int { return 42; }
    #[\Deprecated]
    public function __toString(): string { return ""; }
    public function returnsStatic(): static { return new static; }
    public function returnsThrowable(): Throwable { throw new Error("Dummy"); }
    static public function variadicTest(string|Iterator ...$elements): static { return new static; }
    public function takesUnionType(stdclass|Iterator $arg): void {}
    // test.c answers any call to a method named "test" (get_method / get_static_method handlers).
    public function __call($name, $args) {
        if (strcasecmp($name, 'test') === 0) { return 'test'; }
        throw new Error('Call to undefined method ' . static::class . '::' . $name . '()');
    }
    public static function __callStatic($name, $args) {
        if (strcasecmp($name, 'test') === 0) { return 'test'; }
        throw new Error('Call to undefined method ' . static::class . '::' . $name . '()');
    }
}
class _ZendTestMagicCall { public function __call(string $name, array $args): mixed { return $name; } }
class _ZendTestChildClass extends _ZendTestClass {
    public function returnsThrowable(): Exception { throw new Error("Dummy"); }
}
final class ZendTestGenStubFlagCompatibilityTest {}
trait _ZendTestTrait {
    public $testProp;
    public Traversable|Countable $classUnionProp;
    public function testMethod(): bool { return true; }
}
#[Attribute(Attribute::TARGET_ALL)]
final class ZendTestAttribute {}
#[Attribute(Attribute::TARGET_ALL)]
final class ZendTestAttributeWithArguments {
    public readonly mixed $arg;
    public function __construct(mixed $arg) { $this->arg = $arg; }
}
#[Attribute(Attribute::TARGET_ALL|Attribute::IS_REPEATABLE)]
final class ZendTestRepeatableAttribute {}
#[Attribute(Attribute::TARGET_PARAMETER)]
final class ZendTestParameterAttribute {
    public string $parameter;
    public function __construct(string $parameter) { $this->parameter = $parameter; }
}
#[Attribute(Attribute::TARGET_PROPERTY)]
final class ZendTestPropertyAttribute {
    public string $parameter;
    public function __construct(string $parameter) { $this->parameter = $parameter; }
}
class ZendAttributeTest {
    #[ZendTestRepeatableAttribute]
    #[ZendTestRepeatableAttribute]
    public const TEST_CONST = 1;
    #[ZendTestRepeatableAttribute]
    #[ZendTestPropertyAttribute("testProp")]
    public $testProp;
    #[ZendTestAttribute]
    public function testMethod(): bool { return true; }
}
enum ZendTestUnitEnum { case Foo; case Bar; }
enum ZendTestStringEnum: string {
    case Foo = "Test1";
    case Bar = 'Test2';
    case Baz = "Test2\\a";
    case FortyTwo = "42";
}
enum ZendTestIntEnum: int { case Foo = 1; case Bar = 3; case Baz = -1; }
enum ZendTestEnumWithInterface implements _ZendTestInterface { case Foo; case Bar; }

function zend_test_array_return(): array { return []; }
function zend_test_nullable_array_return(): null|array { return null; }
function zend_test_void_return(): void {}
#[\Deprecated]
function zend_test_deprecated(mixed $arg = null): void {}
#[\Deprecated(message: "custom message")]
function zend_test_deprecated_attr(): void {}
#[\NoDiscard(message: "custom message")]
function zend_test_nodiscard(): int { return 0; }
#[\Deprecated(message: "custom message")]
#[\NoDiscard(message: "custom message 2")]
function zend_test_deprecated_nodiscard(): int { return 0; }
function zend_get_unit_enum(): ZendTestUnitEnum { return ZendTestUnitEnum::Foo; }
function zend_test_zend_ini_parse_quantity(string $str): int { return ini_parse_quantity($str); }
function zend_test_zend_ini_parse_uquantity(string $str): int { return __ini_parse_uquantity($str); }
function zend_test_is_zend_ptr(int $addr): bool { return false; }
function zend_test_gh18756(): void {}
function zend_weakmap_attach(object $object, mixed $value): bool {
    static $map = null;
    $map ??= new WeakMap();
    if (isset($map[$object])) { return false; }
    $map[$object] = $value;
    return true;
}
function zend_iterable(iterable $arg1, ?iterable $arg2 = null): void {}

// Z_PARAM_OBJ_OR_STR and friends: what the weak scalar conversion of an internal parameter does.
function __zt_given(mixed $v): string { return get_debug_type($v); }
function __zt_str(string $fn, string $ty, mixed $v, bool $nullable): ?string {
    if (is_string($v)) { return $v; }
    if ($v === null) {
        if ($nullable) { return null; }
        trigger_error("$fn(): Passing null to parameter #1 (\$param) of type " . ($ty === 'stdClass|string' ? 'string' : $ty) . " is deprecated", E_USER_DEPRECATED);
        return "";
    }
    if (is_int($v) || is_float($v) || is_bool($v)) { return (string) $v; }
    if (is_object($v) && method_exists($v, '__toString')) { return (string) $v; }
    throw new TypeError("$fn(): Argument #1 (\$param) must be of type $ty" . ($nullable ? '|null' : '') . ", " . __zt_given($v) . " given");
}
function zend_string_or_object($param) { return is_object($param) ? $param : __zt_str('zend_string_or_object', 'object|string', $param, false); }
function zend_string_or_object_or_null($param) { return is_object($param) ? $param : __zt_str('zend_string_or_object_or_null', 'object|string', $param, true); }
function zend_string_or_stdclass($param) { return $param instanceof stdClass ? $param : __zt_str('zend_string_or_stdclass', 'stdClass|string', $param, false); }
function zend_string_or_stdclass_or_null($param) { return $param instanceof stdClass ? $param : __zt_str('zend_string_or_stdclass_or_null', 'stdClass|string', $param, true); }
function __zt_num(string $fn, mixed $v, bool $nullable): mixed {
    if (is_int($v) || is_float($v) || is_string($v)) { return $v; }
    if ($v === null) {
        if ($nullable) { return null; }
        trigger_error("$fn(): Passing null to parameter #1 (\$param) of type string|int|float is deprecated", E_USER_DEPRECATED);
        return 0;
    }
    if (is_bool($v)) { return (int) $v; }
    if (is_object($v) && method_exists($v, '__toString')) { return (string) $v; }
    throw new TypeError("$fn(): Argument #1 (\$param) must be of type string|int|float" . ($nullable ? '|null' : '') . ", " . __zt_given($v) . " given");
}
function zend_number_or_string($param) { return __zt_num('zend_number_or_string', $param, false); }
function zend_number_or_string_or_null($param) { return __zt_num('zend_number_or_string_or_null', $param, true); }
