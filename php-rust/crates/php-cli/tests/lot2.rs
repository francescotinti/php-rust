//! S-195, lot 2: unrelated small fixes gated together — class_alias() redeclaration warning, calls to abstract
//! methods, properties on a Closure, typed constructors of Exception / Error / ErrorException.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot2_alias_a() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class foo {} interface b {} var_dump(class_alias("foo","FOO")); var_dump(class_alias("foo","b")); var_dump(class_alias("b","Zed")); class_alias("b","ZED"); class_alias("foo", "\\Zed");"##, r##"[2] Cannot redeclare class FOO (previously declared in Command line code:1)
bool(false)
[2] Cannot redeclare class b (previously declared in Command line code:1)
bool(false)
bool(true)
[2] Cannot redeclare interface ZED (previously declared in Command line code:1)
[2] Cannot redeclare class \Zed (previously declared in Command line code:1)"##, 0);
}

#[test]
fn lot2_alias_b() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class foo {} enum En {} class_alias("foo","en"); class_alias("foo","stdClass"); class_alias("foo","ArrayAccess"); var_dump(class_alias("foo","Bar")); class_alias("En","BAR");"##, r##"[2] Cannot redeclare class en (previously declared in Command line code:1)
[2] Cannot redeclare class stdClass (previously declared in Command line code:1)
[2] Cannot redeclare class ArrayAccess (previously declared in Command line code:1)
bool(true)
[2] Cannot redeclare enum BAR (previously declared in Command line code:1)"##, 0);
}

#[test]
fn lot2_abs_a() {
    check(r##"abstract class Foo { abstract static function bar(); abstract function baz(); static function t() { static::bar(); } } interface I { static function q(); } class C extends Foo { function baz() { parent::baz(); } static function bar() { parent::bar(); } } $t = [fn() => Foo::bar(), fn() => Foo::t(), fn() => I::q(), fn() => Foo::bar(...), fn() => (new C)->baz(), fn() => C::bar(), fn() => Foo::nope(), fn() => Foo::BAR()]; foreach ($t as $i => $f) { try { $e = $f(); echo $i, " ok ", is_object($e) && $e instanceof Throwable ? var_export($e->getMessage(), true) . " " . var_export($e->getCode(), true) : json_encode($e), "\n"; } catch (\Throwable $e) { echo $i, " ", get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"0 Error: Cannot call abstract method Foo::bar()
1 Error: Cannot call abstract method Foo::bar()
2 Error: Cannot call abstract method I::q()
3 Error: Cannot call abstract method Foo::bar()
4 Error: Cannot call abstract method Foo::baz()
5 Error: Cannot call abstract method Foo::bar()
6 Error: Call to undefined method Foo::nope()
7 Error: Cannot call abstract method Foo::bar()"##, 0);
}

#[test]
fn lot2_clo_a() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); $c = function () {}; try { $c->a = 1; } catch (\Error $e) { echo $e->getMessage(), "\n"; } echo $c->a; var_dump(isset($c->a)); try { unset($c->a); echo "u\n"; } catch (\Error $e) { echo $e->getMessage(), "\n"; } try { $c->a++; } catch (\Error $e) { echo $e->getMessage(), "\n"; } try { $c->a[] = 1; } catch (\Error $e) { echo $e->getMessage(), "\n"; } try { $c->a .= "x"; } catch (\Error $e) { echo $e->getMessage(), "\n"; } var_dump(property_exists($c, "a"));"##, r##"Cannot create dynamic property Closure::$a
[2] Undefined property: Closure::$a
bool(false)
u
Cannot create dynamic property Closure::$a
Cannot create dynamic property Closure::$a
Cannot create dynamic property Closure::$a
bool(false)"##, 0);
}

#[test]
fn lot2_exc_a() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class Hello extends Exception {} class MyErr extends ErrorException {} $t = [fn() => new Exception(new stdClass), fn() => new Exception("m", "x"), fn() => new Exception("m", 1, new stdClass), fn() => new Error([]), fn() => new Hello(new stdClass), fn() => new ErrorException(new stdClass), fn() => new MyErr("m", 0, "sev"), fn() => new ErrorException("m", 0, 1, [], 5), fn() => new ErrorException("m", 0, 1, "f", "l")]; foreach ($t as $i => $f) { try { $e = $f(); echo $i, " ok ", is_object($e) && $e instanceof Throwable ? var_export($e->getMessage(), true) . " " . var_export($e->getCode(), true) : json_encode($e), "\n"; } catch (\Throwable $e) { echo $i, " ", get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"0 TypeError: Exception::__construct(): Argument #1 ($message) must be of type string, stdClass given
1 TypeError: Exception::__construct(): Argument #2 ($code) must be of type int, string given
2 TypeError: Exception::__construct(): Argument #3 ($previous) must be of type ?Throwable, stdClass given
3 TypeError: Error::__construct(): Argument #1 ($message) must be of type string, array given
4 TypeError: Exception::__construct(): Argument #1 ($message) must be of type string, stdClass given
5 TypeError: ErrorException::__construct(): Argument #1 ($message) must be of type string, stdClass given
6 TypeError: ErrorException::__construct(): Argument #3 ($severity) must be of type int, string given
7 TypeError: ErrorException::__construct(): Argument #4 ($filename) must be of type ?string, array given
8 TypeError: ErrorException::__construct(): Argument #5 ($line) must be of type ?int, string given"##, 0);
}

#[test]
fn lot2_exc_b() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); $t = [fn() => new Exception(123), fn() => new Exception("m", "5"), fn() => new Exception("m", 1.5), fn() => new Exception(null), fn() => new Exception("m", null), fn() => new TypeError(1.5, true), fn() => new Exception(...["message" => "n", "code" => 3]), fn() => new Error(null, null, null), fn() => new ErrorException("m", 0, 1, null, null), fn() => new RuntimeException("r", 7, new LogicException("p"))]; foreach ($t as $i => $f) { try { $e = $f(); echo $i, " ok ", is_object($e) && $e instanceof Throwable ? var_export($e->getMessage(), true) . " " . var_export($e->getCode(), true) : json_encode($e), "\n"; } catch (\Throwable $e) { echo $i, " ", get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"0 ok '123' 0
1 ok 'm' 5
[8192] Implicit conversion from float 1.5 to int loses precision
2 ok 'm' 1
[8192] Exception::__construct(): Passing null to parameter #1 ($message) of type string is deprecated
3 ok '' 0
[8192] Exception::__construct(): Passing null to parameter #2 ($code) of type int is deprecated
4 ok 'm' 0
5 ok '1.5' 1
6 ok 'n' 3
[8192] Error::__construct(): Passing null to parameter #1 ($message) of type string is deprecated
[8192] Error::__construct(): Passing null to parameter #2 ($code) of type int is deprecated
7 ok '' 0
8 ok 'm' 0
9 ok 'r' 7"##, 0);
}

#[test]
fn lot2_exc_c() {
    check(r##"declare(strict_types=1); $t = [fn() => new Exception(123), fn() => new Exception("m", "5"), fn() => new Exception("m", 1.0), fn() => new Error(null), fn() => new ErrorException("m", 0, "1"), fn() => new Exception("ok", 2)]; foreach ($t as $i => $f) { try { $e = $f(); echo $i, " ok ", is_object($e) && $e instanceof Throwable ? var_export($e->getMessage(), true) . " " . var_export($e->getCode(), true) : json_encode($e), "\n"; } catch (\Throwable $e) { echo $i, " ", get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"0 TypeError: Exception::__construct(): Argument #1 ($message) must be of type string, int given
1 TypeError: Exception::__construct(): Argument #2 ($code) must be of type int, string given
2 TypeError: Exception::__construct(): Argument #2 ($code) must be of type int, float given
3 TypeError: Error::__construct(): Argument #1 ($message) must be of type string, null given
4 TypeError: ErrorException::__construct(): Argument #3 ($severity) must be of type int, string given
5 ok 'ok' 2"##, 0);
}

#[test]
fn lot2_exc_d() {
    check(r##"class E1 extends Exception { protected $code = "abc"; protected $message = "dflt"; } class E2 extends Exception { function __construct($x) { parent::__construct("got " . $x); } } $e = new E1; var_dump($e->getMessage(), $e->getCode()); $e = new E1("m"); var_dump($e->getMessage(), $e->getCode()); $e = new E2(5); var_dump($e->getMessage()); try { throw new E2("t"); } catch (Exception $x) { echo get_class($x), ":", $x->getMessage(), "\n"; }"##, r##"string(4) "dflt"
string(3) "abc"
string(1) "m"
string(3) "abc"
string(5) "got 5"
E2:got t"##, 0);
}

#[test]
fn lot2_pdo_a() {
    check(r##"$p = new PDO("sqlite::memory:"); try { $p->exec("SELEC 1"); } catch (PDOException $e) { var_dump($e->getCode(), $e->errorInfo[0], $e->getLine(), $e->getTraceAsString()); } try { $s = $p->prepare("SELECT * FROM nope"); } catch (PDOException $e) { var_dump($e->getCode(), $e->getLine()); } try { new PDO("nodriver:x"); } catch (PDOException $e) { var_dump($e->getCode(), $e->getMessage()); } try { new PDOException("m", "HY000"); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } var_dump((new PDOException("m", 7))->getCode());"##, r##"string(5) "HY000"
string(5) "HY000"
int(1)
string(55) "#0 Command line code(1): PDO->exec('SELEC 1')
#1 {main}"
string(5) "HY000"
int(1)
int(0)
string(21) "could not find driver"
Exception::__construct(): Argument #2 ($code) must be of type int, string given
int(7)"##, 0);
}
