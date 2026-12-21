//! S-195, lot 25: what Zend refuses while compiling a hooked property: hook list, hook names and modifiers, set parameter, interface and abstract properties, virtual properties, parent hook calls.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ph_dup() {
    check(r##"class T { public $p { get {} get {} } }"##, r##"Fatal error: Cannot redeclare property hook "get" in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_dup_case() {
    check(r##"class T { public $p { get {} GET {} } }"##, r##"Fatal error: Cannot redeclare property hook "GET" in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_dup_set() {
    check(r##"class T { public $p { set {} get {} set {} } }"##, r##"Fatal error: Cannot redeclare property hook "set" in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_empty() {
    check(r##"class T { public $p {} }"##, r##"Fatal error: Property hook list must not be empty in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_empty_iface() {
    check(r##"interface I { public $p {} }"##, r##"Fatal error: Property hook list must not be empty in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_static() {
    check(r##"class T { public static $p { get {} } }"##, r##"Fatal error: Cannot declare hooks for static property in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_static_hook() {
    check(r##"class T { public $p { static get {} } }"##, r##"Fatal error: Cannot use the static modifier on a property hook in Command line code on line 1"##, 255);
}

#[test]
fn ph_unknown() {
    check(r##"class T { public $p { foobar {} } }"##, r##"Fatal error: Unknown hook "foobar" for property T::$p, expected "get" or "set" in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_unknown_priv() {
    check(r##"class T { private $p { foobar {} } }"##, r##"Fatal error: Unknown hook "foobar" for property T::$p, expected "get" or "set" in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_unknown_promo() {
    check(r##"class T { function __construct(public $p { foo {} }) {} }"##, r##"Fatal error: Unknown hook "foo" for property T::$p, expected "get" or "set" in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_variadic() {
    check(r##"class T { public $p { set(...$value) {} } }"##, r##"Fatal error: Parameter $value of set hook T::$p must not be variadic in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_default() {
    check(r##"class T { public $p { set($value = 1) {} } }"##, r##"Fatal error: Parameter $value of set hook T::$p must not have a default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_ref() {
    check(r##"class T { public $p { set(&$value) {} } }"##, r##"Fatal error: Parameter $value of set hook T::$p must not be pass-by-reference in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_two() {
    check(r##"class T { public $p { set($a, $b) {} } }"##, r##"Fatal error: set hook of property T::$p must accept exactly one parameters in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_none() {
    check(r##"class T { public $p { set() {} } }"##, r##"Fatal error: set hook of property T::$p must accept exactly one parameters in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_get_params() {
    check(r##"class T { public $p { get() {} } }"##, r##"Fatal error: get hook of property T::$p must not have a parameter list in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_get_params2() {
    check(r##"class T { public $p { get($a) {} } }"##, r##"Fatal error: get hook of property T::$p must not have a parameter list in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_abstract() {
    check(r##"interface I { abstract public $p { get; } }"##, r##"Fatal error: Property in interface cannot be explicitly abstract. All interface members are implicitly abstract in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_abstract_hook() {
    check(r##"interface I { public $p { abstract get; } }"##, r##"Fatal error: Cannot use the abstract modifier on a property hook in Command line code on line 1"##, 255);
}

#[test]
fn ph_if_final_hook() {
    check(r##"interface I { public $p { final get; } }"##, r##"Fatal error: Property hook cannot be both abstract and final in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_final_prop() {
    check(r##"interface I { final public $p { get; } }"##, r##"Fatal error: Property in interface cannot be final in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_protected() {
    check(r##"interface I { protected $p { get; } }"##, r##"Fatal error: Property in interface cannot be protected or private in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_private() {
    check(r##"interface I { private $p { get; } }"##, r##"Fatal error: Property in interface cannot be protected or private in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_body() {
    check(r##"interface I { public $p { get {} } }"##, r##"Fatal error: Abstract property hook cannot have body in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_nohook() {
    check(r##"interface I { public $p; }"##, r##"Fatal error: Interfaces may only include hooked properties in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_ok() {
    check(r##"interface I { public $p { get; set; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ph_abs_body() {
    check(r##"abstract class T { abstract public $p { get {} set {} } }"##, r##"Fatal error: Abstract property T::$p must specify at least one abstract hook in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_abs_nohook() {
    check(r##"abstract class T { abstract public $p; }"##, r##"Fatal error: Only hooked properties may be declared abstract in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_abs_ok() {
    check(r##"abstract class T { abstract public $p { get; set {} } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ph_abs_nonabs_class() {
    check(r##"class T { abstract public $p { get; } }"##, r##"Fatal error: Class T contains 1 abstract method and must therefore be declared abstract or implement the remaining method (T::$p::get) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_nobody() {
    check(r##"class T { public $p { get; } }"##, r##"Fatal error: Non-abstract property hook must have a body in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_abs_final() {
    check(r##"abstract class T { abstract public $p { final get; } }"##, r##"Fatal error: Property hook cannot be both abstract and final in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_abs_final2() {
    check(r##"abstract class T { abstract final public $p { get; } }"##, r##"Fatal error: Cannot use the final modifier on an abstract property in Command line code on line 1"##, 255);
}

#[test]
fn ph_abs_private() {
    check(r##"abstract class T { abstract private $p { get; } }"##, r##"Fatal error: Property hook cannot be both abstract and private in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_final_private() {
    check(r##"class T { final private $p { get {} } }"##, r##"Fatal error: Property cannot be both final and private in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_final_hook_private() {
    check(r##"class T { private $p { final get {} } }"##, r##"Fatal error: Property hook cannot be both final and private in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_hook_vis() {
    check(r##"class T { public $p { private get {} } }"##, r##"Fatal error: Cannot use the private modifier on a property hook in Command line code on line 1"##, 255);
}

#[test]
fn ph_hook_abstract_mod() {
    check(r##"class T { public $p { abstract get; } }"##, r##"Fatal error: Cannot use the abstract modifier on a property hook in Command line code on line 1"##, 255);
}

#[test]
fn ph_virtual_default() {
    check(r##"class T { public $p = 1 { get => 1; set {} } }"##, r##"Fatal error: Cannot specify default value for virtual hooked property T::$p in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_backed_default_ok() {
    check(r##"class T { public $p = 1 { get => $this->p; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ph_virtual_default_set() {
    check(r##"class T { public $p = 1 { set {} } }"##, r##"Fatal error: Cannot specify default value for virtual hooked property T::$p in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_parent_other_hook() {
    check(r##"class A { public $foo { get => 1; } }
class B extends A { public $foo { set { parent::$foo::get(); } } }"##, r##"Fatal error: Must not use parent::$foo::get() in a different property hook (set) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_parent_other_prop() {
    check(r##"class A { public $bar { get => 1; } }
class B extends A { public $foo { get => parent::$bar::get(); } }"##, r##"Fatal error: Must not use parent::$bar::get() in a different property ($foo) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_parent_outside() {
    check(r##"class A { public $prop { get => 1; } }
class B extends A { function f() { return parent::$prop::get(); } }"##, r##"Fatal error: Must not use parent::$prop::get() outside a property hook in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_parent_ok() {
    check(r##"class A { public $p { get => 1; } }
class B extends A { public $p { get => parent::$p::get() + 1; } }
echo (new B)->p;"##, r##"2"##, 0);
}

#[test]
fn ph_parent_closure() {
    check(r##"class A { public $p { get => 1; } }
class B extends A { public $p { get { return (fn() => parent::$p::get())(); } } }
echo "ok";"##, r##"Fatal error: Must not use parent::$p::get() outside a property hook in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_parent_unknown() {
    check(r##"class A { public $p { get => 1; } }
class B extends A { public $p { get => parent::$p::foo(); } }"##, r##""##, 0);
}

#[test]
fn ph_parent_noparent() {
    check(r##"class B { public $p { get => parent::$p::get(); } }"##, r##""##, 0);
}

#[test]
fn ph_asym_get_only() {
    check(r##"class Foo { public private(set) int $bar { get => 1; } }"##, r##"Fatal error: Read-only virtual property Foo::$bar must not specify asymmetric visibility in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_asym_set_only() {
    check(r##"class Foo { public private(set) int $bar { set {} } }"##, r##"Fatal error: Write-only virtual property Foo::$bar must not specify asymmetric visibility in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_asym_ok() {
    check(r##"class Foo { public private(set) int $bar { get => $this->bar; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ph_readonly() {
    check(r##"class T { public readonly int $p { get => 1; } }"##, r##"Fatal error: Hooked properties cannot be readonly in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_type() {
    check(r##"class T { public int $p { set(string $p) {} } }"##, r##"Fatal error: Type of parameter $p of hook T::$p::set must be compatible with property type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_type_ok() {
    check(r##"class T { public int $p { set(int|string $p) { $this->p = (int)$p; } } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ph_set_type_untyped_prop() {
    check(r##"class T { public $p { set(int $p) {} } }"##, r##"Fatal error: Type of parameter $p of hook T::$p::set must be compatible with property type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_type_sub() {
    check(r##"class T { public int|string $p { set(int $p) {} } }"##, r##"Fatal error: Type of parameter $p of hook T::$p::set must be compatible with property type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_type_null() {
    check(r##"class T { public ?int $p { set(int $p) {} } }"##, r##"Fatal error: Type of parameter $p of hook T::$p::set must be compatible with property type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_untyped_typed_prop() {
    check(r##"class T { public int $p { set($p) { $this->p = $p; } } }
echo "ok";"##, r##"Fatal error: Type of parameter $p of hook T::$p::set must be compatible with property type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_abs_asym() {
    check(r##"abstract class T { abstract public private(set) int $p { get; } }
echo "ok";"##, r##"Fatal error: Read-only virtual property T::$p must not specify asymmetric visibility in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_asym() {
    check(r##"interface I { public private(set) int $p { get; } }
echo "ok";"##, r##"Fatal error: Read-only virtual property I::$p must not specify asymmetric visibility in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_abs_default() {
    check(r##"abstract class T { abstract public $p = 1 { get; } }"##, r##"Fatal error: Cannot specify default value for virtual hooked property T::$p in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_trait_nobody() {
    check(r##"trait T { public $p { get; } }"##, r##"Fatal error: Non-abstract property hook must have a body in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_static_unknown() {
    check(r##"class T { public static $p { foobar {} } }"##, r##"Fatal error: Cannot declare hooks for static property in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_ml() {
    check(r##"class T {
    public $a;
    public $p {
        get {}
        foobar {}
    }
}"##, r##"Fatal error: Unknown hook "foobar" for property T::$p, expected "get" or "set" in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_ml_dup() {
    check(r##"class T {
    public $p {
        get {}
        #[A]
        get {}
    }
}"##, r##"Fatal error: Cannot redeclare property hook "get" in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_ml_virt() {
    check(r##"class T {
    #[A]
    public
    $p = 1 {
        get => 1;
    }
}"##, r##"Fatal error: Cannot specify default value for virtual hooked property T::$p in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_ml_asym() {
    check(r##"class Foo {
    public private(set) int
    $bar {
        get => 1;
    }
}"##, r##"Fatal error: Read-only virtual property Foo::$bar must not specify asymmetric visibility in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_ml_parent() {
    check(r##"class A { public $p { get => 1; } }
class B extends A {
    function f() {
        return 1 +
            parent::$p::get();
    }
}"##, r##"Fatal error: Must not use parent::$p::get() outside a property hook in Command line code on line 5
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_ml_absbody() {
    check(r##"abstract class T {
    abstract
    public $p {
        get {}
    }
}"##, r##"Fatal error: Abstract property T::$p must specify at least one abstract hook in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_ml_set() {
    check(r##"class T {
    public $p {
        get => 1;
        set(
            ...$value) {}
    }
}"##, r##"Fatal error: Parameter $value of set hook T::$p must not be variadic in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_ml_if() {
    check(r##"interface I {
    #[A]
    protected
    $p { get; }
}"##, r##"Fatal error: Property in interface cannot be protected or private in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_anon() {
    check(r##"$o = new class { public $p { foobar {} } };"##, r##"Fatal error: Unknown hook "foobar" for property class@anonymous::$p, expected "get" or "set" in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_short_set_virt() {
    check(r##"class T { public $p = 1 { set => $value; } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ph_closure_backed() {
    check(r##"class T { public $p = 1 { get { return (fn() => $this->p)(); } } }"##, r##"Fatal error: Cannot specify default value for virtual hooked property T::$p in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_mixed() {
    check(r##"class T { public $p { set(mixed $p) {} } }
echo "ok";"##, r##"Fatal error: Type of parameter $p of hook T::$p::set must be compatible with property type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_set_wider() {
    check(r##"class T { public int $p { set(int|float|null $p) {} } }
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn ph_if_plain_priv() {
    check(r##"interface I { private $p; }"##, r##"Fatal error: Property in interface cannot be protected or private in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_if_static() {
    check(r##"interface I { public static $p; }"##, r##"Fatal error: Interfaces may only include hooked properties in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_priv_final_nobody() {
    check(r##"class Test {
    private $prop { final get; }
}"##, r##"Fatal error: Property hook cannot be both final and private in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_parent_fn_noparent() {
    check(r##"class B { function f() { return parent::$p::get(); } }"##, r##"Fatal error: Must not use parent::$p::get() outside a property hook in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_asym_untyped() {
    check(r##"class C { public private(set) $d { get => 1; } }"##, r##"Fatal error: Property with asymmetric visibility C::$d must have type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_child_default() {
    check(r##"class P { public $prop; }
class C extends P { public $prop = 1 { get => 2; } }
var_dump((new C)->prop);"##, r##"int(2)"##, 0);
}

#[test]
fn ph_child_asym() {
    check(r##"class P { public int $bar = 1; }
class C extends P { public private(set) int $bar { get => 1; } }
echo "ok";"##, r##"Fatal error: Set access level of C::$bar must be omitted (as in class P) in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_priv_final_unknown() {
    check(r##"class T { private $p { final foo {} } }"##, r##"Fatal error: Property hook cannot be both final and private in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn ph_trait_default() {
    check(r##"trait T { public $p = 1 { get => 1; } }"##, r##"Fatal error: Cannot specify default value for virtual hooked property T::$p in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
