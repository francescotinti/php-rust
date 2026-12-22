//! S-195, lot 30: variance checks left open by a class nobody has declared: the autoload at the declaration, «Could not check compatibility», the property and constant forms, classes in the making, what the autoloader throws
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a() {
    check(r##"class A{function m():X{}}
class B extends A{function m():Y{}}
class X{}
class Y extends X{}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn c() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():object{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"load Y

Fatal error: Could not check compatibility between B::m(): Y and A::m(): object, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn d() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X{}}
class B extends A{function m():X{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn e() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(X $x){}}
class B extends A{function m(Y $x){}}
echo "ok";"##, r##"load X
load Y

Fatal error: Could not check compatibility between B::m(Y $x) and A::m(X $x), because class X is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn f() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{public X $p;}
class B extends A{public X $p;}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn g() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{public X $p;}
class B extends A{public Y $p;}
echo "ok";"##, r##"load Y
load X

Fatal error: Type of B::$p must be X (as in class A) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn h() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{const X C=null;}
class B extends A{const Y C=null;}
echo "ok";"##, r##"Fatal error: Cannot use null as value for class constant A::C of type X in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn i() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(X $x){}}
class B extends A{function m($x){}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn j() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():mixed{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn k() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():?X{}}
class B extends A{function m():?Y{}}
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between B::m(): ?Y and A::m(): ?X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn l() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X{}}
function f(){ class B extends A{function m():Y{}} }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn m() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
interface A{function m():X;}
class B implements A{function m():Y{}}
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n() {
    check(r##"echo "start\n";
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"start

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn o() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class X{}
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"load Y

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn p() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n"; if($c=="Y"){ class Y extends X{} }});
class X{}
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"load Y
ok"##, 0);
}

#[test]
fn q() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X|int{}}
class B extends A{function m():int{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn r() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():int{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"Fatal error: Declaration of B::m(): Y must be compatible with A::m(): int in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(int $x){}}
class B extends A{function m(Y|int $x){}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn u() {
    check(r##"class A{function m():X{}}
if(true){class B extends A{function m():Y{}}}
class X{}
class Y extends X{}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn v() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X{}}
class B extends A{function m():Y{}}
class C extends B{function m():Z{}}
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn w() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
trait T{ abstract function m():X; }
class B{use T; function m():Y{}}
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and T::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn x() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():static{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"Fatal error: Declaration of B::m(): Y must be compatible with A::m(): static in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn y() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{public ?X $p;}
class B extends A{public X|null $p;}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn z() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X&Z{}}
class B extends A{function m():X&Z{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ab() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(object $x){}}
class B extends A{function m(Y $x){}}
echo "ok";"##, r##"Fatal error: Declaration of B::m(Y $x) must be compatible with A::m(object $x) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ac() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(Y $x){}}
class B extends A{function m(object $x){}}
echo "ok";"##, r##"load Y

Fatal error: Could not check compatibility between B::m(object $x) and A::m(Y $x), because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ad() {
    check(r##"class A{function m():Iterator{}}
class B extends A{function m():Generator{yield 1;}}
class C extends A{function m():Closure{}}
echo "ok";"##, r##"Fatal error: Declaration of C::m(): Closure must be compatible with A::m(): Iterator in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ae() {
    check(r##"class A{function m():?object{}}
class B extends A{function m():?Closure{}}
$b=new B; echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn af() {
    check(r##"$b=new B; echo "ok";
class A{function m():Traversable{}}
class B extends A{function m():Generator{yield 1;}}"##, r##"ok"##, 0);
}

#[test]
fn ag() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():object|int{}}
class B extends A{function m():Y|int{}}
echo "ok";"##, r##"load Y

Fatal error: Could not check compatibility between B::m(): Y|int and A::m(): object|int, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ah() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X|object{}}
class B extends A{function m():X{}}
echo "ok";"##, r##"Fatal error: Type X|object contains both object and a class type, which is redundant in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ai() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
interface Y{}
class A{function m():object{}}
class B extends A{function m():X&Y{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn aj() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():object{}}
class B extends A{function m():X&Y{}}
echo "ok";"##, r##"load X
load Y

Fatal error: Could not check compatibility between B::m(): X&Y and A::m(): object, because class X is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ak() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
interface Y{}
class A{function m():object|int{}}
class B extends A{function m():(X&Y)|Z{}}
echo "ok";"##, r##"load X
load Z

Fatal error: Could not check compatibility between B::m(): (X&Y)|Z and A::m(): object|int, because class X is not available in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n1() {
    check(r##"namespace N;
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"load N\Y
load N\X

Fatal error: Could not check compatibility between N\B::m(): N\Y and N\A::m(): N\X, because class N\Y is not available in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n2() {
    check(r##"namespace N;
spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():\X{}}
class B extends A{function m():sub\Y{}}
echo "ok";"##, r##"load N\sub\Y
load X

Fatal error: Could not check compatibility between N\B::m(): N\sub\Y and N\A::m(): X, because class N\sub\Y is not available in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n3() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n"; if($c==="Y"){ eval("class Y extends X{}"); } if($c==="X"){ eval("class X{}"); } if($c==="I"){ eval("interface I{}"); }});
class A{function m():X{}}
class B extends A{function m():Y{}}
var_dump((new B) instanceof A, class_exists("Y",false));"##, r##"load Y
load X
bool(true)
bool(true)"##, 0);
}

#[test]
fn n4() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n"; if($c==="Y"){ eval("class Y extends X{}"); } if($c==="X"){ eval("class X{}"); } if($c==="I"){ eval("interface I{}"); }});
class A{function m(Y $a){}}
class B extends A{function m(X $a){}}
echo "ok";"##, r##"load Y
load X
ok"##, 0);
}

#[test]
fn n5() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n"; if($c==="Y"){ eval("class Y extends X{}"); } if($c==="X"){ eval("class X{}"); } if($c==="I"){ eval("interface I{}"); }});
class A{function m(X $a){}}
class B extends A{function m(Y $a){}}
echo "ok";"##, r##"load X
load Y

Fatal error: Declaration of B::m(Y $a) must be compatible with A::m(X $a) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n6() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n"; if($c==="Y"){ eval("class Y extends X{}"); } if($c==="X"){ eval("class X{}"); } if($c==="I"){ eval("interface I{}"); }});
class A{function m():Y{}}
class B extends A{function m():X{}}
echo "ok";"##, r##"load X
load Y

Fatal error: Declaration of B::m(): X must be compatible with A::m(): Y in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n7() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
abstract class A{abstract function m():X;}
class B extends A{function m():Y{}}
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n8() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
interface J{function m():X;}
interface K extends J{function m():Y;}
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between K::m(): Y and J::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n9() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{static function m():X{}}
class B extends A{static function m():Y{}}
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n10() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X{}}
$o=new class extends A{function m():Y{}};
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between A@anonymous::m(): Y and A::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n11() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{private function m():X{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n12() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function __construct(X $x){}}
class B extends A{function __construct(Y $x){}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n13() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{public static X $p;}
class B extends A{public static Y $p;}
echo "ok";"##, r##"load Y
load X

Fatal error: Type of B::$p must be X (as in class A) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n14() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{public ?X $p;}
class B extends A{public ?Y $p;}
echo "ok";"##, r##"load Y
load X

Fatal error: Type of B::$p must be ?X (as in class A) in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n15() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{const ?X C=null;}
class B extends A{const ?Y C=null;}
echo "ok";"##, r##"load Y
load X

Fatal error: Type of B::C must be compatible with A::C of type ?X in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n16() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
interface J{const ?X C=null;}
class B implements J{const ?Y C=null;}
echo "ok";"##, r##"load Y
load X

Fatal error: Type of B::C must be compatible with J::C of type ?X in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n17() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():X{}}
class B extends A{function m():Y{}}
class C extends B{}
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n18() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
echo "top\n";
class A{function m():X{}}
if(true){ class B extends A{function m():Y{}} }
echo "ok";"##, r##"top
load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n19() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
function f(){ class B extends A{function m():Y{}} echo "in\n"; }
class A{function m():X{}}
echo "ok\n"; f(); echo "after";"##, r##"ok
load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 2
Stack trace:
#0 Command line code(4): f()
#1 {main}"##, 255);
}

#[test]
fn n21() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
trait T{ function m():Y{} }
class A{function m():X{}}
class B extends A{ use T; }
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n22() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): self{}}
class B extends A{function m(): Y{}}
echo "ok";"##, r##"load Y

Fatal error: Could not check compatibility between B::m(): Y and A::m(): A, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n23() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): X{}}
class B extends A{function m(): self{}}
echo "ok";"##, r##"load X

Fatal error: Could not check compatibility between B::m(): B and A::m(): X, because class X is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n24() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): X{}}
class B extends A{function m(): static{}}
echo "ok";"##, r##"Fatal error: Declaration of B::m(): static must be compatible with A::m(): X in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n25() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): ?X{}}
class B extends A{function m(): null{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n26() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): X|Y{}}
class B extends A{function m(): Y{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n27() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): X|Y{}}
class B extends A{function m(): Y|X{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n28() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): X{}}
class B extends A{function m(): x{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n29() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(X ...$a){}}
class B extends A{function m(Y ...$a){}}
echo "ok";"##, r##"load X
load Y

Fatal error: Could not check compatibility between B::m(Y ...$a) and A::m(X ...$a), because class X is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n30() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): iterable{}}
class B extends A{function m(): Y{}}
echo "ok";"##, r##"load Y

Fatal error: Could not check compatibility between B::m(): Y and A::m(): Traversable|array, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n31() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): callable{}}
class B extends A{function m(): Y{}}
echo "ok";"##, r##"load Y

Fatal error: Could not check compatibility between B::m(): Y and A::m(): callable, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n32() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): X{}}
class B extends A{function m(){}}
echo "ok";"##, r##"Fatal error: Declaration of B::m() must be compatible with A::m(): X in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n33() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(){}}
class B extends A{function m(): Y{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n34() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
enum E{ case A; function m(): Y{} }
interface J{function m(): X;}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n35() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
interface J{function m(): X;}
enum E implements J{ case A; function m(): Y{} }
echo "ok";"##, r##"load Y
load X

Fatal error: Could not check compatibility between E::m(): Y and J::m(): X, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n38() {
    check(r##"class A{function m():X{}}
class B extends A{function m():Y{}}
echo "never";"##, r##"Fatal error: Could not check compatibility between B::m(): Y and A::m(): X, because class Y is not available in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n39() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
echo class_exists("B",false) ? "B early\n" : "B late\n";
class A{function m():X{}}
class B extends A{function m():X{}}
echo "ok";"##, r##"B early
ok"##, 0);
}

#[test]
fn n40() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n"; if($c==="Y"){ eval("class Y extends X{}"); } if($c==="X"){ eval("class X{}"); } if($c==="I"){ eval("interface I{}"); }});
echo class_exists("B",false) ? "B early\n" : "B late\n";
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"B late
load Y
load X
ok"##, 0);
}

#[test]
fn n41() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n"; if($c==="Y"){ eval("class Y extends X{}"); } if($c==="X"){ eval("class X{}"); } if($c==="I"){ eval("interface I{}"); }});
$b = new B;
class A{function m():X{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"load B

Fatal error: Uncaught Error: Class "B" not found in Command line code:2
Stack trace:
#0 {main}
  thrown in Command line code on line 2"##, 255);
}

#[test]
fn n42() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():Closure{}}
class B extends A{function m():Y{}}
echo "ok";"##, r##"load Y

Fatal error: Could not check compatibility between B::m(): Y and A::m(): Closure, because class Y is not available in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn n43() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m():Y|Generator{}}
class B extends A{function m():Generator{yield;}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n44() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): ArrayAccess&Countable{}}
class B extends A{function m(): ArrayObject{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn n45() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n";});
class A{function m(): mysqli_result|false{}}
class B extends A{function m(): false{}}
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ap() {
    check(r##"spl_autoload_register(function($c){echo "load $c\n"; if(in_array($c,["X","Y","P","Q"])) eval("class $c ".(($c=="Y")?"extends X":(($c=="Q")?"extends P":""))."{}");});
class A{function m():X{}
function n():P{}}
class B extends A{function m():Y{}
function n():Q{}}
echo "ok";"##, r##"load Y
load X
load Q
load P
ok"##, 0);
}
