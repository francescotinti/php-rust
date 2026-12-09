//! S-195 p.80 — `#[\Override]` (methods 8.3, properties 8.5): a tagged member with no parent / interface
//! counterpart is a compile-time fatal; a legitimate override is accepted.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn override_ok1() {
    let script = r##"class P1 { function m() {} static function s() {} protected function pr() {} }
class C1 extends P1 { #[\Override] function m() {} #[\Override] static function s() {} #[\Override] protected function pr() {} }
interface I1 { function i(); }
class C2 implements I1 { #[\Override] function i() {} }
abstract class A1 { abstract function a(); }
class C3 extends A1 { #[\Override] function a() {} }
interface I0 { function z(); } interface I3 extends I0 { #[\Override] function z(); }
abstract class A2 implements I1 {} class C4 extends A2 { #[\Override] function i() {} }
trait T1 { #[\Override] function m() {} } class C5 extends P1 { use T1; }
class G1 { function __construct() {} } abstract class G2 { abstract function __construct(); } class G3 extends G2 { #[\Override] function __construct() {} }
interface IC { function __construct(); } class G4 implements IC { #[\Override] function __construct() {} }
enum E0 implements I1 { case A; #[\Override] function i() {} }
class C6 extends C1 { #[\OVERRIDE] function M() {} }
$o = new class extends P1 { #[\Override] function m() {} };
class Q1 { public $p; protected static $s; } class Q2 extends Q1 { #[\Override] public $p; #[\Override] protected static $s; }
class S1 { #[\Override] function __toString(): string { return 's'; } } interface S2 { #[\Override] function __toString(): string; }
echo "all ok\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"all ok"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_plain() {
    let script = r##"class C { 
  function a() {}
  #[\Override] function nope() {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: C::nope() has #[\Override] attribute, but no matching parent method exists in Command line code on line 3
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_private() {
    let script = r##"class P { private function m() {} }
class C extends P {
  #[\Override] function m() {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: C::m() has #[\Override] attribute, but no matching parent method exists in Command line code on line 3
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_ctor() {
    let script = r##"class P { function __construct() {} }
class C extends P { #[\Override] function __construct() {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: C::__construct() has #[\Override] attribute, but no matching parent method exists in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_enum() {
    let script = r##"enum E { case A; #[\Override] function zz() {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: E::zz() has #[\Override] attribute, but no matching parent method exists in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_iface() {
    let script = r##"interface I { #[\Override] function zz(); }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: I::zz() has #[\Override] attribute, but no matching parent method exists in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_anon() {
    let script = r##"echo "before\n"; $o = new class { #[\Override] function zz() {} };"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: class@anonymous::zz() has #[\Override] attribute, but no matching parent method exists in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_prop() {
    let script = r##"class P { private $p; }
class C extends P { #[\Override] public $p; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: C::$p has #[\Override] attribute, but no matching parent property exists in Command line code on line 2
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_static() {
    let script = r##"class C { #[\Override] static function st() {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: C::st() has #[\Override] attribute, but no matching parent method exists in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_ns() {
    let script = r##"namespace App\Model; class C { #[\Override] function zz() {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: App\Model\C::zz() has #[\Override] attribute, but no matching parent method exists in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_imported() {
    let script = r##"namespace App; use Override; class C { #[Override] function zz() {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: App\C::zz() has #[\Override] attribute, but no matching parent method exists in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_other_attr() {
    let script = r##"namespace App; #[\Attribute] class Override {} class C { #[Override] function zz() {} } echo "user attr ok\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"user attr ok"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_abstract_own() {
    let script = r##"abstract class C { #[\Override] abstract function zz(); }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: C::zz() has #[\Override] attribute, but no matching parent method exists in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_bad_promoted() {
    let script = r##"class C { function __construct(#[\Override] public $x) {} }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Fatal error: C::$x has #[\Override] attribute, but no matching parent property exists in Command line code on line 1
Stack trace:
#0 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_fwd_parent() {
    let script = r##"class C extends P { #[\Override] function m() {} } class P { function m() {} } echo "fwd ok\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"fwd ok"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn override_hook() {
    let script = r##"class P { public $p { get => 1; } } class C extends P { public $p { #[\Override] get => 2; } } echo "hook ok\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"hook ok"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
