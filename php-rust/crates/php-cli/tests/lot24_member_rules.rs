//! S-195, lot 24: what a class-like may not declare (members twice, a constant called class, private final constants, set visibility), nested declarations, namespaces.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn cm_final_priv() {
    check(r##"class Foo
{
private final const A = "foo";
}"##, r##"Fatal error: Private constant Foo::A cannot be final as it is not visible to other classes in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_final_priv2() {
    check(r##"class Foo
{
final private const A = "foo", B = 1;
}"##, r##"Fatal error: Private constant Foo::A cannot be final as it is not visible to other classes in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_class() {
    check(r##"class Obj
{
const CLASS = "class";
}"##, r##"Fatal error: A class constant must not be called 'class'; it is reserved for class name fetching in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_class2() {
    check(r##"interface Obj
{
const A = 1, class = 2;
}"##, r##"Fatal error: A class constant must not be called 'class'; it is reserved for class name fetching in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_case_class() {
    check(r##"enum E
{
case CLASS;
}"##, r##"Fatal error: A class constant must not be called 'class'; it is reserved for class name fetching in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_method() {
    check(r##"class test {
function foo() {}
function FOO() {}
}"##, r##"Fatal error: Cannot redeclare test::FOO() in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_prop() {
    check(r##"class test {
var $var;
var $var;
}"##, r##"Fatal error: Cannot redeclare test::$var in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_prop_static() {
    check(r##"class test {
public $var;
public static $var;
}"##, r##"Fatal error: Cannot redeclare test::$var in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_cpp() {
    check(r##"class Test {
public $prop;
public function __construct(public $prop) {}
}"##, r##"Fatal error: Cannot redeclare Test::$prop in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_cpp2() {
    check(r##"class Test {
public function __construct(public $prop) {}
public $prop;
}"##, r##"Fatal error: Cannot redeclare Test::$prop in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_const() {
    check(r##"class Test {
const A = 1;
const A = 2;
}"##, r##"Fatal error: Cannot redefine class constant Test::A in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_case() {
    check(r##"enum Test {
case A;
case A;
}"##, r##"Fatal error: Cannot redefine class constant Test::A in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_case_const() {
    check(r##"enum Test {
const A = 1;
case A;
}"##, r##"Fatal error: Cannot redefine class constant Test::A in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_iface() {
    check(r##"interface I {
function a();
function a();
}"##, r##"Fatal error: Cannot redeclare I::a() in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_trait() {
    check(r##"trait T {
public $a;
public $a;
}"##, r##"Fatal error: Cannot redeclare T::$a in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_dup_same_stmt() {
    check(r##"class T {
public $a, $b,
 $a;
}"##, r##"Fatal error: Cannot redeclare T::$a in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cm_ok() {
    check(r##"class T { public $a; public static $b; const a = 1; function a() {} function __construct(public $c) {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn av_weaker() {
    check(r##"class Foo {
private protected(set) string $bar;
}"##, r##"Fatal error: Visibility of property Foo::$bar must not be weaker than set visibility in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn av_weaker_cpp() {
    check(r##"class Foo {
public function __construct(
private protected(set) string $bar
) {}
}"##, r##"Fatal error: Visibility of property Foo::$bar must not be weaker than set visibility in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn av_weaker2() {
    check(r##"class Foo {
protected public(set) string $bar;
}"##, r##"Fatal error: Visibility of property Foo::$bar must not be weaker than set visibility in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn av_weaker3() {
    check(r##"class Foo {
private public(set) string $bar;
}"##, r##"Fatal error: Visibility of property Foo::$bar must not be weaker than set visibility in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn av_ok() {
    check(r##"class Foo { public private(set) string $a; public protected(set) string $b; protected private(set) string $c; private private(set) string $d; public(set) string $e; }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn nc_nested() {
    check(r##"class test {
function foo() {
class test2 {
}
}
}
echo "Done";"##, r##"Fatal error: Class declarations may not be nested in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nc_nested_iface() {
    check(r##"class test {
function foo() {
interface test2 {
}
}
}"##, r##"Fatal error: Class declarations may not be nested in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nc_nested_enum() {
    check(r##"class test {
function foo() {
enum test2 {
}
}
}"##, r##"Fatal error: Class declarations may not be nested in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nc_nested_trait() {
    check(r##"class test {
function foo() {
trait test2 {
}
}
}"##, r##"Fatal error: Class declarations may not be nested in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nc_fn_class() {
    check(r##"function foo() {
class test2 {
}
}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn nc_anon() {
    check(r##"class test { function foo() { return new class {}; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn nc_closure() {
    check(r##"class test { function foo() { $f = function() {
class X {}
}; } }"##, r##"Fatal error: Class declarations may not be nested in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn as_custom() {
    check(r##"namespace FooBar;
function assert() {}"##, r##"Fatal error: Defining a custom assert() function is not allowed, as the function has special semantics in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn as_global() {
    check(r##"function assert() {}"##, r##"Fatal error: Defining a custom assert() function is not allowed, as the function has special semantics in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn as_method() {
    check(r##"namespace A; class C { function assert() {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn nn_nested() {
    check(r##"namespace foo {
namespace oops {
}
}"##, r##"Fatal error: Namespace declarations cannot be nested in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nn_two() {
    check(r##"namespace a;
namespace b;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn nn_name() {
    check(r##"namespace NAMEspace;"##, r##"Fatal error: Cannot use 'NAMEspace' as namespace name in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nn_name_sub() {
    check(r##"namespace A\namespace;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn nn_outside() {
    check(r##"namespace foo {
}
$a = "oops";
namespace {
}"##, r##"Fatal error: No code may exist outside of namespace {} in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nn_outside_decl() {
    check(r##"declare(ticks=1);
namespace foo {
}
namespace {
echo "ok";
}"##, r##"ok"##, 0);
}

#[test]
fn nn_outside_first() {
    check(r##"echo 1;
namespace foo {
}"##, r##"Fatal error: Namespace declaration statement has to be the very first statement or after any declare call in the script in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nn_mixed() {
    check(r##"namespace a;
namespace b {
}"##, r##"Fatal error: Cannot mix bracketed namespace declarations with unbracketed namespace declarations in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nn_mixed2() {
    check(r##"namespace a {
}
namespace b;"##, r##"Fatal error: Cannot mix bracketed namespace declarations with unbracketed namespace declarations in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nn_first() {
    check(r##"echo 1;
namespace a;"##, r##"Fatal error: Namespace declaration statement has to be the very first statement or after any declare call in the script in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn nn_first_ok() {
    check(r##"declare(ticks=1);
namespace a;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ti_static_list() {
    check(r##"trait SomeTrait {
public function foobar() {}
}
class Test {
use SomeTrait {
SomeTrait::foobar insteadof static;
}
}"##, r##"Fatal error: Cannot use "static" as trait name, as it is reserved in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ti_static_ref() {
    check(r##"trait SomeTrait {
public function foobar() {}
}
class Test {
use SomeTrait {
static::foobar insteadof SomeTrait;
}
}"##, r##"Fatal error: Cannot use "static" as trait name, as it is reserved in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ti_self_alias() {
    check(r##"trait SomeTrait {
public function foobar() {}
}
class Test {
use SomeTrait {
self::foobar as x;
}
}"##, r##"Fatal error: Cannot use "self" as trait name, as it is reserved in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ord_body_first() {
    check(r##"class C {
function a() { $this = 1; }
function a() {}
}"##, r##"Fatal error: Cannot re-assign $this in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ord_ns() {
    check(r##"namespace N { class X { function f(); } }
echo 1;"##, r##"Fatal error: Non-abstract method N\X::f() must contain body in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ord_static() {
    check(r##"function f() {
$this = 1;
static $a;
static $a;
}"##, r##"Fatal error: Cannot re-assign $this in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn cpp_twice() {
    check(r##"class C { function __construct(public $a, public $a) {} }"##, r##"Fatal error: Redefinition of parameter $a in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
