//! S-195, lot 24: imports against the names a file declares (`use` aliases already in use, declarations under an imported name).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn us_decl_then_use() {
    check(r##"namespace Foo;
class Ex {}
use Blah\Exception;
use Blah\Ex;"##, r##"Fatal error: Cannot use Blah\Ex as Ex because the name is already in use in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_global_decl_use() {
    check(r##"class B extends A {}
class A {}
use Foo\B;"##, r##"Fatal error: Cannot use Foo\B as B because the name is already in use in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_same_ns_ok() {
    check(r##"namespace Foo;
class Bar {}
use Foo\Bar;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_twice() {
    check(r##"use A\B;
use C\B;"##, r##"Fatal error: Cannot use C\B as B because the name is already in use in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_twice_same() {
    check(r##"use A\B;
use A\B;"##, r##"Fatal error: Cannot use A\B as B because the name is already in use in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_twice_case() {
    check(r##"use A\B;
use C\b;"##, r##"Fatal error: Cannot use C\b as b because the name is already in use in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_alias() {
    check(r##"use A\B as X;
use C\D as x;"##, r##"Fatal error: Cannot use C\D as x because the name is already in use in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_ok() {
    check(r##"use A\B; use function A\B; use const A\B; use A\{C, D as E}; use function A\{f, g};
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_group() {
    check(r##"use A\{B, C as B};"##, r##"Fatal error: Cannot use A\C as B because the name is already in use in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_mixed() {
    check(r##"use A\{B, function B, const B};
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_class_import() {
    check(r##"namespace Foo {
class Bar {}
}
namespace Bazzle {
use Foo\Bar;
class Bar {}
}"##, r##"Fatal error: Cannot redeclare class Bazzle\Bar (previously declared as local import) in Command line code on line 6
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_iface_import() {
    check(r##"namespace Bazzle;
use Foo\Bar;
interface Bar {}"##, r##"Fatal error: Cannot redeclare class Bazzle\Bar (previously declared as local import) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_trait_import() {
    check(r##"namespace Bazzle;
use Foo\Bar;
trait bar {}"##, r##"Fatal error: Cannot redeclare class Bazzle\bar (previously declared as local import) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_enum_import() {
    check(r##"use Foo\Bar;
enum Bar {}"##, r##"Fatal error: Cannot redeclare class Bar (previously declared as local import) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_fn_import() {
    check(r##"namespace Foo {
function bar() {}
}
namespace Bazzle {
use function Foo\bar;
function bar() {}
}"##, r##"Fatal error: Cannot redeclare function Bazzle\bar() (previously declared as local import) in Command line code on line 6
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_fn_import_g() {
    check(r##"namespace {
use function foo\bar;
function bar() {}
}"##, r##"Fatal error: Cannot redeclare function bar() (previously declared as local import) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_const_import() {
    check(r##"namespace Foo {
const BAR = 42;
}
namespace Bazzle {
use const Foo\BAR;
const BAR = 24;
}"##, r##"Fatal error: Cannot declare const Bazzle\BAR because the name is already in use in Command line code on line 6
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_const_import_g() {
    check(r##"namespace {
use const foo\bar;
const bar = 42;
}"##, r##"Fatal error: Cannot declare const bar because the name is already in use in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_const_before() {
    check(r##"namespace {
const bar = 42;
use const foo\bar;
}
namespace {
echo "Done";
}"##, r##"Fatal error: Cannot use const foo\bar as bar because the name is already in use in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_const_case_ok() {
    check(r##"const bar = 42;
use const foo\BAR;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_const_conflict() {
    check(r##"namespace foo {
const baz = 42;
}
namespace bar {
const baz = 42;
}
namespace {
use const foo\baz, bar\baz;
echo "Done";
}"##, r##"Fatal error: Cannot use const bar\baz as baz because the name is already in use in Command line code on line 8
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_fn_case() {
    check(r##"namespace {
use function foo\bar;
use function foo\BAR;
}"##, r##"Fatal error: Cannot use function foo\BAR as BAR because the name is already in use in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_fn_cond() {
    check(r##"if (0) {
function foo() {
}
}
use function bar\foo;
echo "Done";"##, r##"Fatal error: Cannot use function bar\foo as foo because the name is already in use in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_fn_conflict() {
    check(r##"namespace foo {
function baz() {}
}
namespace bar {
function baz() {}
}
namespace {
use function foo\baz, bar\baz;
}"##, r##"Fatal error: Cannot use function bar\baz as baz because the name is already in use in Command line code on line 8
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_fn_before() {
    check(r##"namespace {
function bar() {}
use function foo\bar;
}
namespace {
echo "Done";
}"##, r##"Fatal error: Cannot use function foo\bar as bar because the name is already in use in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_reset() {
    check(r##"namespace A;
use X\Y;
namespace B;
use Z\Y;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_reset_decl() {
    check(r##"namespace A;
use X\Y;
namespace B;
class Y {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_seen_other_ns() {
    check(r##"namespace A;
class Y {}
namespace B;
use X\Y;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_null() {
    check(r##"namespace foo;
const NULL = 1;"##, r##"Fatal error: Cannot redeclare constant 'NULL' in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_true_g() {
    check(r##"const TRUE = 1;"##, r##"Fatal error: Cannot redeclare constant 'TRUE' in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_fn_class_same() {
    check(r##"use A\foo;
function foo() {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_self_fn() {
    check(r##"namespace A;
use function A\f;
function f() {}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_method_ok() {
    check(r##"use function A\f;
class C { function f() {} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_anon_ok() {
    check(r##"use A\B;
$x = new class {};
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn us_class_in_fn() {
    check(r##"use A\B;
function g() {
class B {}
}"##, r##"Fatal error: Cannot redeclare class B (previously declared as local import) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn us_reset_seen() {
    check(r##"namespace {
function f() {}
}
namespace Ns {
function f() {}
}
namespace {
use function Ns\f;
echo "ok";
}"##, r##"ok"##, 0);
}

#[test]
fn us_reset_seen_cls() {
    check(r##"namespace {
class C {}
}
namespace {
use Ns\C;
echo "ok";
}"##, r##"ok"##, 0);
}
