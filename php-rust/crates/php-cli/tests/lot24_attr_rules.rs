//! S-195, lot 24: internal attributes judged at compile time: targets, repetition, and what #[\Attribute], #[\AllowDynamicProperties], #[\Deprecated], #[\NoDiscard] refuse.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn at_abs() {
    check(r##"#[Attribute]
abstract
class
Demo {}
echo "x";"##, r##"Fatal error: Cannot apply #[\Attribute] to abstract class Demo in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn at_enum() {
    check(r##"#[\Attribute]
enum Demo {}"##, r##"Fatal error: Cannot apply #[\Attribute] to enum Demo in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn at_iface() {
    check(r##"#[Attribute]
interface Demo {}"##, r##"Fatal error: Cannot apply #[\Attribute] to interface Demo in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn at_trait() {
    check(r##"#[Attribute]
trait Demo {}"##, r##"Fatal error: Cannot apply #[\Attribute] to trait Demo in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn at_ok() {
    check(r##"#[Attribute]
final class Demo {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn at_ns() {
    check(r##"namespace N;
#[Attribute]
abstract class Demo {}"##, r##""##, 0);
}

#[test]
fn at_ns_fq() {
    check(r##"namespace N;
#[\Attribute]
abstract class Demo {}"##, r##"Fatal error: Cannot apply #[\Attribute] to abstract class N\Demo in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn at_use() {
    check(r##"namespace N;
use Attribute as A;
#[A]
abstract class Demo {}"##, r##"Fatal error: Cannot apply #[\Attribute] to abstract class N\Demo in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn at_user() {
    check(r##"namespace N;
class Attribute {}
#[Attribute]
abstract class Demo {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn adp_enum() {
    check(r##"#[AllowDynamicProperties]
enum Test {}"##, r##"Fatal error: Cannot apply #[\AllowDynamicProperties] to enum Test in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn adp_iface() {
    check(r##"#[AllowDynamicProperties]
interface Test {}"##, r##"Fatal error: Cannot apply #[\AllowDynamicProperties] to interface Test in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn adp_trait() {
    check(r##"#[AllowDynamicProperties]
trait Test {}"##, r##"Fatal error: Cannot apply #[\AllowDynamicProperties] to trait Test in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn adp_ro() {
    check(r##"#[AllowDynamicProperties]
readonly class Foo {}"##, r##"Fatal error: Cannot apply #[\AllowDynamicProperties] to readonly class Foo in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn adp_anon() {
    check(r##"$x = new #[AllowDynamicProperties] readonly class {};"##, r##"Fatal error: Cannot apply #[\AllowDynamicProperties] to readonly class class@anonymous in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn adp_ok() {
    check(r##"#[AllowDynamicProperties]
class Foo {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn dep_class() {
    check(r##"#[\Deprecated]
class Demo {}"##, r##"Fatal error: Cannot apply #[\Deprecated] to class Demo in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn dep_enum() {
    check(r##"#[\Deprecated]
enum Demo {}"##, r##"Fatal error: Cannot apply #[\Deprecated] to enum Demo in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn dep_iface() {
    check(r##"#[\Deprecated]
interface Demo {}"##, r##"Fatal error: Cannot apply #[\Deprecated] to interface Demo in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn dep_trait() {
    check(r##"#[\Deprecated]
trait Demo {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn dep_anon() {
    check(r##"$x = new #[\Deprecated] class {};"##, r##"Fatal error: Cannot apply #[\Deprecated] to class class@anonymous in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_clone() {
    check(r##"class Clazz {
#[\NoDiscard]
public function __clone() {}
}"##, r##"Fatal error: Method Clazz::__clone cannot be #[\NoDiscard] in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_ctor() {
    check(r##"class Clazz {
#[\NoDiscard]
public function __construct() {}
}"##, r##"Fatal error: Method Clazz::__construct cannot be #[\NoDiscard] in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_void() {
    check(r##"#[\NoDiscard]
function test(): void { return; }"##, r##"Fatal error: A void function does not return a value, but #[\NoDiscard] requires a return value in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_never() {
    check(r##"#[\NoDiscard]
function test(): never { throw new Exception; }"##, r##"Fatal error: A never returning function does not return a value, but #[\NoDiscard] requires a return value in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_void_m() {
    check(r##"class C {
#[\NoDiscard]
public function test(): void { return; }
}"##, r##"Fatal error: A void method does not return a value, but #[\NoDiscard] requires a return value in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_closure() {
    check(r##"$f = #[\NoDiscard] function(): void {};
echo "ok";"##, r##"Fatal error: A void function does not return a value, but #[\NoDiscard] requires a return value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_arrow() {
    check(r##"$f = #[\NoDiscard] fn(): never => throw new Exception;
echo "ok";"##, r##"Fatal error: A never returning function does not return a value, but #[\NoDiscard] requires a return value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_class() {
    check(r##"#[NoDiscard]
class Demo {}"##, r##"Fatal error: Attribute "NoDiscard" cannot target class (allowed targets: function, method) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nd_prop() {
    check(r##"class C {
#[NoDiscard]
public $p;
}"##, r##"Fatal error: Attribute "NoDiscard" cannot target property (allowed targets: function, method) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_fn() {
    check(r##"#[Attribute]
function a1() { }"##, r##"Fatal error: Attribute "Attribute" cannot target function (allowed targets: class) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_const() {
    check(r##"#[Attribute]
const EXAMPLE = "Foo";"##, r##"Fatal error: Attribute "Attribute" cannot target constant (allowed targets: class) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_param() {
    check(r##"function demo(
#[Deprecated] $v
) {}"##, r##"Fatal error: Attribute "Deprecated" cannot target parameter (allowed targets: class, function, method, class constant, constant) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_rtwc_class() {
    check(r##"#[ReturnTypeWillChange]
class Foo {}"##, r##"Fatal error: Attribute "ReturnTypeWillChange" cannot target class (allowed targets: method) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_rtwc_fn() {
    check(r##"#[ReturnTypeWillChange]
function foo() {}"##, r##"Fatal error: Attribute "ReturnTypeWillChange" cannot target function (allowed targets: method) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_rtwc_prop() {
    check(r##"class Foo {
#[ReturnTypeWillChange]
public $p;
}"##, r##"Fatal error: Attribute "ReturnTypeWillChange" cannot target property (allowed targets: method) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_rtwc_ok() {
    check(r##"class Foo {
#[ReturnTypeWillChange]
public function m() {}
}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn tg_sens_fn() {
    check(r##"#[SensitiveParameter]
function foo() {}"##, r##"Fatal error: Attribute "SensitiveParameter" cannot target function (allowed targets: parameter) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_sens_ok() {
    check(r##"function foo(#[SensitiveParameter] $a) {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn tg_ovr_class() {
    check(r##"#[Override]
class Foo {}"##, r##"Fatal error: Attribute "Override" cannot target class (allowed targets: method, property) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_ovr_fn() {
    check(r##"#[Override]
function foo() {}"##, r##"Fatal error: Attribute "Override" cannot target function (allowed targets: method, property) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_adp_method() {
    check(r##"class Foo {
#[AllowDynamicProperties]
public function m() {}
}"##, r##"Fatal error: Attribute "AllowDynamicProperties" cannot target method (allowed targets: class) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_attr_cconst() {
    check(r##"class Foo {
#[Attribute]
const X = 1;
}"##, r##"Fatal error: Attribute "Attribute" cannot target class constant (allowed targets: class) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_attr_case() {
    check(r##"enum Foo {
#[Attribute]
case X;
}"##, r##"Fatal error: Attribute "Attribute" cannot target class constant (allowed targets: class) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_dep_prop() {
    check(r##"class Foo {
#[Deprecated]
public $p;
}"##, r##"Fatal error: Attribute "Deprecated" cannot target property (allowed targets: class, function, method, class constant, constant) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_dep_case() {
    check(r##"enum Foo {
#[Deprecated]
case X;
}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn tg_closure() {
    check(r##"$f = #[Attribute] function() {};"##, r##"Fatal error: Attribute "Attribute" cannot target function (allowed targets: class) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_arrow() {
    check(r##"$f = #[Attribute] fn() => 1;"##, r##"Fatal error: Attribute "Attribute" cannot target function (allowed targets: class) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_hook() {
    check(r##"class Foo {
public $p {
#[Attribute]
get => 1; }
}"##, r##"Fatal error: Attribute "Attribute" cannot target method (allowed targets: class) in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_cpp() {
    check(r##"class Foo {
public function __construct(#[ReturnTypeWillChange] public $p) {} }"##, r##"Fatal error: Attribute "ReturnTypeWillChange" cannot target parameter (allowed targets: method) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn tg_delayed() {
    check(r##"#[DelayedTargetValidation]
#[Attribute]
function a1() { }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn tg_two() {
    check(r##"#[Attribute]
#[ReturnTypeWillChange]
function a1() { }"##, r##"Fatal error: Attribute "Attribute" cannot target function (allowed targets: class) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rp_attr() {
    check(r##"#[Attribute]
#[Attribute]
class A1 { }"##, r##"Fatal error: Attribute "Attribute" must not be repeated in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rp_same_list() {
    check(r##"#[Attribute, Attribute]
class A1 { }"##, r##"Fatal error: Attribute "Attribute" must not be repeated in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rp_dep_const() {
    check(r##"#[Deprecated]
#[Deprecated]
const MY_CONST = true;"##, r##"Fatal error: Attribute "Deprecated" must not be repeated in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rp_delayed() {
    check(r##"#[DelayedTargetValidation]
#[NoDiscard]
#[NoDiscard]
class Demo {}"##, r##"Fatal error: Attribute "NoDiscard" must not be repeated in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rp_case() {
    check(r##"#[Attribute]
#[\attribute]
class A1 { }"##, r##"Fatal error: Attribute "Attribute" must not be repeated in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rp_target_first() {
    check(r##"#[Attribute]
#[Attribute]
function f() { }"##, r##"Fatal error: Attribute "Attribute" cannot target function (allowed targets: class) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn rp_user() {
    check(r##"#[Foo]
#[Foo]
class A1 { }
echo "ok";"##, r##"ok"##, 0);
}
