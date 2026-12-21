//! S-195, lot 23: an enum case serializes as `E:<len>:"<Class>:<Case>";` and unserializes to the case singleton.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn es_unit() {
    check(r##"enum Foo { case Bar; } echo serialize(Foo::Bar), "\n"; var_dump(Foo::Bar === unserialize(serialize(Foo::Bar)));"##, r##"E:7:"Foo:Bar";
bool(true)"##, 0);
}

#[test]
fn es_backed() {
    check(r##"enum F: string { case A = "a"; } echo serialize(F::A), "\n"; var_dump(unserialize(serialize(F::A)));"##, r##"E:3:"F:A";
enum(F::A)"##, 0);
}

#[test]
fn es_ns() {
    check(r##"namespace A\B; enum F: int { case A = 1; } echo serialize(F::A), "\n"; var_dump(unserialize(serialize(F::A)) === F::A);"##, r##"E:7:"A\B\F:A";
bool(true)"##, 0);
}

#[test]
fn es_array() {
    check(r##"enum E { case A; case B; } echo serialize([E::A, E::A, E::B, "k" => E::B]), "\n";"##, r##"a:4:{i:0;E:3:"E:A";i:1;r:2;i:2;E:3:"E:B";s:1:"k";r:4;}"##, 0);
}

#[test]
fn es_obj() {
    check(r##"enum E { case A; case B; } $o = new stdClass; $o->e = E::A; $o->f = E::A; $o->g = $o; echo serialize([E::A, $o, E::B, $o]), "\n"; var_dump(unserialize(serialize([E::A, $o, E::B, $o])));"##, r##"a:4:{i:0;E:3:"E:A";i:1;O:8:"stdClass":3:{s:1:"e";r:2;s:1:"f";r:2;s:1:"g";r:3;}i:2;E:3:"E:B";i:3;r:3;}
array(4) {
  [0]=>
  enum(E::A)
  [1]=>
  object(stdClass)#4 (3) {
    ["e"]=>
    enum(E::A)
    ["f"]=>
    enum(E::A)
    ["g"]=>
    *RECURSION*
  }
  [2]=>
  enum(E::B)
  [3]=>
  object(stdClass)#4 (3) {
    ["e"]=>
    enum(E::A)
    ["f"]=>
    enum(E::A)
    ["g"]=>
    *RECURSION*
  }
}"##, 0);
}

#[test]
fn es_un() {
    check(r##"enum Foo { case Bar; case Quux; } $b = unserialize('E:7:"Foo:Bar";'); var_dump($b, $b === Foo::Bar, unserialize('E:8:"Foo:Quux";'));"##, r##"enum(Foo::Bar)
bool(true)
enum(Foo::Quux)"##, 0);
}

#[test]
fn es_un_const() {
    check(r##"enum Foo { case Bar; const Baz = Foo::Bar; } var_dump(unserialize('E:7:"Foo:Baz";'));"##, r##"Warning: unserialize(): Foo::Baz is not an enum case in Command line code on line 1

Warning: unserialize(): Error at offset 14 of 14 bytes in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn es_un_colon() {
    check(r##"enum Foo { case Bar; } var_dump(unserialize('E:6:"FooBar";'));"##, r##"Warning: unserialize(): Invalid enum name 'FooBar' (missing colon) in Command line code on line 1

Warning: unserialize(): Error at offset 0 of 13 bytes in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn es_un_nonenum() {
    check(r##"class Foo {} var_dump(unserialize('E:7:"Foo:Bar";'));"##, r##"Warning: unserialize(): Class 'Foo' is not an enum in Command line code on line 1

Warning: unserialize(): Error at offset 0 of 14 bytes in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn es_un_nocase() {
    check(r##"enum Foo { case Bar; } var_dump(unserialize('E:7:"Foo:Baz";'));"##, r##"Warning: unserialize(): Undefined constant Foo::Baz in Command line code on line 1

Warning: unserialize(): Error at offset 14 of 14 bytes in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn es_un_noclass() {
    check(r##"var_dump(unserialize('E:7:"Nop:Bar";'));"##, r##"Warning: unserialize(): Class 'Nop' not found in Command line code on line 1

Warning: unserialize(): Error at offset 0 of 14 bytes in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn es_un_nested() {
    check(r##"enum E { case A; } var_dump(unserialize('a:2:{i:0;E:3:"E:A";i:1;E:3:"E:Z";}')); var_dump(unserialize('a:2:{i:0;E:3:"X:A";i:1;i:1;}'));"##, r##"Warning: unserialize(): Undefined constant E::Z in Command line code on line 1

Warning: unserialize(): Error at offset 33 of 34 bytes in Command line code on line 1
bool(false)

Warning: unserialize(): Class 'X' not found in Command line code on line 1

Warning: unserialize(): Error at offset 9 of 28 bytes in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn es_un_ref() {
    check(r##"enum E { case A; } $x = unserialize('a:2:{i:0;E:3:"E:A";i:1;R:2;}'); var_dump($x); $y = unserialize('a:2:{i:0;E:3:"E:A";i:1;r:2;}'); var_dump($y);"##, r##"array(2) {
  [0]=>
  &enum(E::A)
  [1]=>
  &enum(E::A)
}
array(2) {
  [0]=>
  enum(E::A)
  [1]=>
  enum(E::A)
}"##, 0);
}

#[test]
fn es_un_auto() {
    check(r##"spl_autoload_register(function($c) { echo "load $c\n"; if ($c === "Lz") { eval("enum Lz { case A; }"); } }); var_dump(unserialize('E:4:"Lz:A";'));"##, r##"load Lz
enum(Lz::A)"##, 0);
}

#[test]
fn es_un_iface() {
    check(r##"interface I extends UnitEnum {} var_dump(unserialize('E:3:"I:A";')); var_dump(unserialize('E:10:"UnitEnum:A";'));"##, r##"Warning: unserialize(): Class 'I' is not an enum in Command line code on line 1

Warning: unserialize(): Error at offset 0 of 10 bytes in Command line code on line 1
bool(false)

Warning: unserialize(): Class 'UnitEnum' is not an enum in Command line code on line 1

Warning: unserialize(): Error at offset 0 of 18 bytes in Command line code on line 1
bool(false)"##, 0);
}

#[test]
fn es_un_allowed() {
    check(r##"enum E { case A; } var_dump(unserialize('E:3:"E:A";', ["allowed_classes" => false]));"##, r##"enum(E::A)"##, 0);
}

#[test]
fn es_json() {
    check(r##"enum F: string { case A = "a"; } var_dump(json_encode(F::A), var_export(F::A, true));"##, r##"string(3) ""a""
string(5) "\F::A""##, 0);
}
