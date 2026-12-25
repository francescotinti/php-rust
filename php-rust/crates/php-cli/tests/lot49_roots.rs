//! S-195, lot 49: the AST printer of assert() for anonymous classes, interfaces, traits, enums and property hooks; the link-time Fatal of an anonymous class left to its `new`; Stringable declared by contract; `$closure->__invoke(...)`; loose comparison of closures; autoload of the class a callable names; Closure and Generator to the introspection builtins; is_callable() syntax-only on an object.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ast_anonymous_class() {
    check(r##"try { assert(false && new class(1, x: 2) extends A implements I, J { use T; const X = 1; public $p = 1; function f() {} }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && new #[A1, A2(1)] #[A3] readonly class { }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && new class() {}); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { $x = new class { }; return new class(...$a) {}; }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && new #[Attr(static function ($foo) { echo $foo; })] class {}); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
"##, r##"assert(false && new class(1, x: 2) extends A implements I, J {
    use T;
    public const X = 1;
    public $p = 1;
    public function f() {
    }

})
assert(false && new #[A1, A2(1)] #[A3] class {
})
assert(false && new class {
})
assert(false && function () {
    $x = new class {
    };
    return new class(...$a) {
    };
})
assert(false && new #[Attr(static function ($foo) {
    echo $foo;
})] class {
})"##, 0);
}

#[test]
fn ast_property_hooks() {
    check(r##"try { assert(false && new class { public $prop1 { get; set; } public $prop2 { get { return parent::$prop1::get(); } final set { echo 'Foo'; $this->prop1 = 42; } } public $prop3 = 1 { get => 42; } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && new class { public function __construct(#[Foo] public private(set) bool $boolVal = false { final set => $this->boolVal = 1; }, public $y { get => 1; set { } }) {} }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { enum E { const A = 1; case X; #[A] #[B(1)] case Y; } abstract class Q { public function __construct(private readonly int $a { get => 1; }, #[X] $b = [1]) {} public $h = [1, 2] { get => $this->h; set { $this->h = $value; } } } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
"##, r##"assert(false && new class {
    public $prop1 {
        get;
        set;
    }
    public $prop2 {
        get {
            return parent::$prop1::get();
        }
        final set {
            echo 'Foo';
            $this->prop1 = 42;
        }
    }
    public $prop3 = 1 {
        get => 42;
    }
})
assert(false && new class {
    public function __construct(#[Foo] public private(set) bool $boolVal = false {
        final set => $this->boolVal = 1;
    }, public $y {
        get => 1;
        set {
        }
    }) {
    }

})
assert(false && function () {
    enum E {
        public const A = 1;
        case X;
        #[A]
        #[B(1)]
        case Y;
    }

    abstract class Q {
        public function __construct(private int $a {
            get => 1;
        }, #[X] $b = [1]) {
        }

        public $h = [1, 2] {
            get => $this->h;
            set {
                $this->h = $value;
            }
        }
    }

})"##, 0);
}

#[test]
fn ast_interface_trait_enum() {
    check(r##"try { assert(false && function () { enum Foo { case Bar; } #[EnumAttr] enum IntFoo: int implements I { #[CaseAttr] case Bar = 1 << 0; case Baz = 1 << 1; const X = self::Bar; use T; public function self() { return $this; } public static function s(): static { return self::Bar; } } enum S: string { case A = 'a'; } return false; }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { #[A1] class Test1 { #[A1] #[A2] public const FOO = 'foo'; #[A2] public $x; #[A3] function a() { } } #[A2] interface Test2 { } #[A3] trait Test3 { } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { interface I { public $x { get; } public string $y { set; } } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
try { assert(false && function () { final readonly class R { } abstract class Q { abstract public $x { get; } abstract function f(); final protected static function g() {} } enum E: string implements I, J { } interface K { } }); } catch (AssertionError $e) { echo $e->getMessage(), "\n"; }
"##, r##"assert(false && function () {
    enum Foo {
        case Bar;
    }

    #[EnumAttr]
    enum IntFoo: int implements I {
        #[CaseAttr]
        case Bar = 1 << 0;
        case Baz = 1 << 1;
        public const X = self::Bar;
        use T;
        public function self() {
            return $this;
        }

        public static function s(): static {
            return self::Bar;
        }

    }

    enum S: string {
        case A = 'a';
    }

    return false;
})
assert(false && function () {
    #[A1]
    class Test1 {
        #[A1]
        #[A2]
        public const FOO = 'foo';
        #[A2]
        public $x;
        #[A3]
        public function a() {
        }

    }

    #[A2]
    interface Test2 {
    }

    #[A3]
    trait Test3 {
    }

})
assert(false && function () {
    interface I {
        public $x {
            get;
        }
        public string $y {
            set;
        }
    }

})
assert(false && function () {
    final readonly class R {
    }

    abstract class Q {
        public $x {
            get;
        }
        public abstract function f();

        protected static final function g() {
        }

    }

    enum E: string implements I, J {
    }

    interface K {
    }

})"##, 0);
}

#[test]
fn anonymous_class_abstract_members_deferred() {
    check(r##"interface I { function f(); function g(); }
abstract class P { abstract function h(); }
echo "start\n";
if (0) { $x = new class { public $p { get; set; } }; $y = new class implements I {}; $z = new class extends P {}; }
function never() { return new class implements I { function f() {} }; }
$ok = new class implements I { function f() {} function g() {} }; echo get_class($ok) === (new ReflectionClass($ok))->name ? "ok\n" : "no\n";
try { $o = new class { abstract function f(); }; } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Fatal error: Non-abstract property hook must have a body in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn stringable_declared_by_contract() {
    check(r##"interface MyS { public function __toString(): string; }
interface Sub extends MyS {}
interface Other {}
abstract class A1 { abstract function __toString(): string; }
class B1 implements Other { function __toString(): string { return ''; } }
class C1 extends B1 {}
class D1 implements Stringable, Other { function __toString(): string { return ''; } }
class E1 implements Other, Stringable { function __toString(): string { return ''; } }
trait T1 { function __toString(): string { return ''; } }
class F1 { use T1; }
enum En: string implements Other { case A = 'a'; }
$an = new class { function __toString(): string { return ''; } };
foreach (['MyS', 'Sub', 'A1', 'B1', 'D1', 'E1', 'F1', 'Stringable', get_class($an)] as $c) {
  $r = new ReflectionClass($c);
  echo strstr($c, "\0", true) ?: $c, ': ', implode(',', $r->getInterfaceNames()), ' | ', implode(',', array_keys(class_implements($c))), ' | ', var_export($r->implementsInterface('Stringable'), true), ' ', var_export(is_subclass_of($c, 'Stringable'), true), ' ', var_export(is_a($c, 'Stringable', true), true), ' ', count($r->getInterfaces()), "\n";
}
var_dump($an instanceof Stringable, new F1 instanceof Stringable, (new ReflectionClass('T1'))->getInterfaceNames());
var_dump(in_array('Stringable', get_declared_interfaces()));
"##, r##"MyS: Stringable | Stringable | true true true 1
Sub: MyS,Stringable | MyS,Stringable | true true true 2
A1: Stringable | Stringable | true true true 1
B1: Other,Stringable | Other,Stringable | true true true 2
D1: Stringable,Other | Stringable,Other | true true true 2
E1: Other,Stringable | Other,Stringable | true true true 2
F1: Stringable | Stringable | true true true 1
Stringable:  |  | true false true 0
class@anonymous: Stringable | Stringable | true true true 1
bool(true)
bool(true)
array(0) {
}
bool(true)"##, 0);
}

#[test]
fn closure_invoke_first_class_callable() {
    check(r##"$closure = function($a = 1) { return "OK$a"; }; $c2 = Closure::fromCallable([$closure, '__invoke']); echo $c2(3), "\n"; var_dump($c2 === $closure, $c2 == $closure);
$g9 = strlen(...); $h = $g9->__invoke(...); echo $h("abc"), "\n"; var_dump($h == $g9, $h === $g9); try { $g9->nope(...); } catch (Error $e) { echo $e->getMessage(), "\n"; }
class K { function m() { return 1; } static function s() { return 2; } } $k = new K; $f = $k->m(...); $f2 = $f->__invoke(...); var_dump($f2(), $f === $f2, (new ReflectionFunction($f2))->getName()); $x = [$f, '__invoke']; var_dump($x()); $y = Closure::fromCallable('K::s')->__invoke(...); var_dump($y());"##, r##"OK3
bool(true)
bool(true)
3
bool(true)
bool(true)
Call to undefined method Closure::nope()
int(1)
bool(true)
string(1) "m"
int(1)
int(2)"##, 0);
}

#[test]
fn closure_loose_comparison() {
    check(r##"$a = function() {}; $b = function() {}; $c = $a; $d = $a->bindTo(null); $e = clone $a;
var_dump($a == $b, $a == $c, $a == $d, $a == $e, $a != $b, $a <=> $c, $a < $b, $a > $b, $a == 1, $a == null, $a == "x", [$a] == [$c], [$a] == [$b], in_array($c, [$a]), in_array($b, [$a]), array_search($a, [$b, $c]));
class K { function m() {} static function s() {} }
$k = new K; $k2 = new K;
var_dump($k->m(...) == $k->m(...), $k->m(...) == $k2->m(...), K::s(...) == K::s(...), strlen(...) == strlen(...), strlen(...) == 'strlen'(...), strlen(...) == STRLEN(...), strlen(...) === strlen(...), Closure::fromCallable('K::s') == K::s(...), Closure::fromCallable([$k, 'm']) == $k->m(...));
var_dump(array_unique([strlen(...), strlen(...), strrev(...)], SORT_REGULAR) == [strlen(...), 2 => strrev(...)]);
"##, r##"Notice: Object of class Closure could not be converted to int in Command line code on line 2
bool(false)
bool(true)
bool(false)
bool(false)
bool(true)
int(0)
bool(false)
bool(false)
bool(true)
bool(false)
bool(false)
bool(true)
bool(false)
bool(true)
bool(false)
int(1)
bool(true)
bool(false)
bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn callable_class_autoload_and_not_found() {
    check(r##"spl_autoload_register(static function ($class) { echo "Autoloading {$class}\n"; if ($class === 'Au') { eval('class Au { public static function m() { echo "Called ", __METHOD__, "\n"; } }'); } });
class Foo { public static function __callStatic(string $n, array $a) { echo "cs\n"; } public function inst() {} private static function priv() {} public static function pub() { return 1; } }
class Bar { public static function m2() {} private static function pv() {} function __call($n, $a) {} }
try { Closure::fromCallable('Nope::x'); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }try { Closure::fromCallable(['Nope3', 'x']); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }try { $c = Closure::fromCallable('Au::m'); $c(); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }var_dump(is_callable('Nope4::x'), is_callable(['Nope5', 'x']));try { $n = 'Nope6'; $x = $n::x(...); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }try { $x = \Ns\Nope7::x(...); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }try { array_map('Nope8::x', [1]); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }try { $f = 'Nope9::x'; $f(...); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
"##, r##"Autoloading Nope
TypeError: Failed to create closure from callable: class "Nope" not found
Autoloading Nope3
TypeError: Failed to create closure from callable: class "Nope3" not found
Autoloading Au
Called Au::m
Autoloading Nope4
Autoloading Nope5
bool(false)
bool(false)
Autoloading Nope6
Error: Class "Nope6" not found
Autoloading Ns\Nope7
Error: Class "Ns\Nope7" not found
Autoloading Nope8
TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class "Nope8" not found
Autoloading Nope9
Error: Class "Nope9" not found"##, 0);
}

#[test]
fn closure_generator_introspection() {
    check(r##"$c = function() {}; $g = (function() { yield 1; })();
var_dump(method_exists(Closure::class, "__invoke"), method_exists('closure', "__INVOKE"), method_exists($c, "__INVOKE"), method_exists($c, 'bind'), method_exists($c, 'BINDTO'), method_exists('Closure', 'call'), method_exists('Closure', 'fromCallable'), method_exists($c, 'nope'), method_exists('Closure', 'nope'), method_exists($c, '__construct'), method_exists('Closure', '__construct'));
var_dump(is_a($c, 'closure'), is_a($c, 'Closure'), is_a($c, 'stdClass'), $c instanceof Closure, is_subclass_of($c, 'Closure'), is_a('Closure', 'Closure', true), is_a($g, 'generator'), is_a($g, 'Traversable'), is_a($g, 'iterator'));
foreach ([[$c, '__invoke'], [$c, '__INVOKE'], [$c, 'nope'], $c] as $cb) { var_dump(is_callable($cb, true, $n)); echo $n, "\n"; var_dump(is_callable($cb, false, $n)); echo $n, "\n"; }
var_dump(get_class_methods('Closure'), get_class_methods($c) === get_class_methods('Closure'), get_parent_class($c), get_class($c), class_implements($c));
"##, r##"bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
bool(true)
bool(false)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
Closure::__invoke
bool(true)
Closure::__invoke
bool(true)
Closure::__INVOKE
bool(true)
Closure::__INVOKE
bool(true)
Closure::nope
bool(false)
Closure::nope
bool(true)
{closure:Command line code:1}
bool(true)
{closure:Command line code:1}
array(5) {
  [0]=>
  string(4) "bind"
  [1]=>
  string(6) "bindTo"
  [2]=>
  string(4) "call"
  [3]=>
  string(12) "fromCallable"
  [4]=>
  string(10) "getCurrent"
}
bool(true)
bool(false)
string(7) "Closure"
array(0) {
}"##, 0);
}

#[test]
fn is_callable_syntax_only_object() {
    check(r##"class I { function __invoke() {} } class N {} class M { function __call($a, $b) {} }
foreach ([new I, new N, new M, [new N, 'x'], [new N, 5], 'nofn', 'N::x', 5, null, [1, 2], ['N'], fn() => 1, [fn() => 1, 'zz']] as $v) { var_dump(is_callable($v, true, $n), $n, is_callable($v, false, $n2), $n2); }
"##, r##"bool(true)
string(11) "I::__invoke"
bool(true)
string(11) "I::__invoke"
bool(false)
string(11) "N::__invoke"
bool(false)
string(11) "N::__invoke"
bool(false)
string(11) "M::__invoke"
bool(false)
string(11) "M::__invoke"
bool(true)
string(4) "N::x"
bool(false)
string(4) "N::x"
bool(false)
string(5) "Array"
bool(false)
string(5) "Array"
bool(true)
string(4) "nofn"
bool(false)
string(4) "nofn"
bool(true)
string(4) "N::x"
bool(false)
string(4) "N::x"
bool(false)
string(1) "5"
bool(false)
string(1) "5"
bool(false)
string(0) ""
bool(false)
string(0) ""
bool(false)
string(5) "Array"
bool(false)
string(5) "Array"
bool(false)
string(5) "Array"
bool(false)
string(5) "Array"
bool(true)
string(29) "{closure:Command line code:2}"
bool(true)
string(29) "{closure:Command line code:2}"
bool(true)
string(11) "Closure::zz"
bool(false)
string(11) "Closure::zz""##, 0);
}
