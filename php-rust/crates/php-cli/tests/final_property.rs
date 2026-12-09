//! S-195 p.81 — `final` properties (8.4; promoted 8.5) cannot be redeclared below; asymmetric visibility needs a
//! type; `#[\Override]` accepts a used trait's abstract method as prototype.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn finalprop_f_plain() {
    let script = r##"class P { final public $a = 1; }
class C extends P { public $a = 2; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$a in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_typed() {
    let script = r##"class P { final protected int $b = 1; }
class C extends P { protected int $b = 2; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$b in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_aset() {
    let script = r##"class P { public private(set) int $c = 1; }
class C extends P { public int $c = 2; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$c in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_promoted() {
    let script = r##"class P { function __construct(final public int $e = 1) {} }
class C extends P { public int $e = 2; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$e in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_promoted_child() {
    let script = r##"class P { final public $a = 1; }
class C extends P { function __construct(public $a = 2) {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$a in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_grand() {
    let script = r##"class P { final public $a = 1; } class M extends P {}
class C extends M { public $a = 2; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$a in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_private_ok() {
    let script = r##"class P { private $a = 1; } class C extends P { public $a = 2; } echo "private ok\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"private ok"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_final_private() {
    let script = r##"class P { final private $a = 1; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Property cannot be both final and private in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_static() {
    let script = r##"class P { final public static $s = 1; }
class C extends P { public static $s = 2; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$s in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_hook() {
    let script = r##"class P { final public $h { get => 1; } }
class C extends P { public $h { get => 2; } }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$h in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_trait() {
    let script = r##"trait T { final public $a = 1; } class P { use T; }
class C extends P { public $a = 2; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$a in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_same_ok() {
    let script = r##"class P { final public $a = 1; } class C extends P { function m() { return $this->a; } } echo (new C)->m(), "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"1"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_f_final_readonly() {
    let script = r##"class P { final public readonly int $a; }
class C extends P { public readonly int $a; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Cannot override final property P::$a in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_a_untyped() {
    let script = r##"class C { public private(set) $d = 1; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Property with asymmetric visibility C::$d must have type in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_a_promoted() {
    let script = r##"namespace N; class C { function __construct(public protected(set) $d = 1) {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Property with asymmetric visibility N\C::$d must have type in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_a_hook() {
    let script = r##"class C { public private(set) $d { get => 1; } }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: Property with asymmetric visibility C::$d must have type in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_ov_trait_abstract() {
    let script = r##"trait T { public abstract function t(): void; }
class C { use T; #[\Override] public function t(): void {} }
echo "Done\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"Done"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn finalprop_refl() {
    let script = r##"final class Fc {} readonly class Rc {} class Pf { final public $a = 1; public private(set) int $c = 3; public $d; function __construct(final public readonly int $e = 5) {} }
foreach (['a', 'c', 'd', 'e'] as $n) { $r = new ReflectionProperty('Pf', $n); echo $n, ' ', var_export($r->isFinal(), true), ' ', $r->getModifiers(), ' ', implode(',', Reflection::getModifierNames($r->getModifiers())), ' | ', trim((string) $r), "\n"; }
foreach (['Fc', 'Rc', 'Pf'] as $c) { $r = new ReflectionClass($c); echo $c, ' ', var_export($r->isReadOnly(), true), ' ', $r->getModifiers(), ' ', implode(',', Reflection::getModifierNames($r->getModifiers())), "\n"; }
echo ReflectionClass::IS_READONLY, ' ', ReflectionClass::IS_FINAL, ' ', ReflectionProperty::IS_FINAL, "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"a true 33 final,public | Property [ final public $a = 1 ]
c true 4129 final,public,private(set) | Property [ final public private(set) int $c = 3 ]
d false 1 public | Property [ public $d = NULL ]
e true 2209 final,public,protected(set),readonly | Property [ final public protected(set) readonly int $e ]
Fc false 32 final
Rc true 65536 readonly
Pf false 0 
65536 32 32"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
