//! S-195, lot 12: `C::{$name}` with a non-string name is a TypeError, after the class is resolved.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn cc_a() {
    check(r##"class Foo { const BAR="bar"; } foreach ([42, null, 1.5, true, [], new stdClass, "BAR", "NOPE", ""] as $c) { try { var_dump(Foo::{$c}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } $o = new Foo; $c = "BAR"; var_dump($o::{$c}); $r = &$c; var_dump(Foo::{$r});"##, r##"TypeError: Cannot use value of type int as class constant name
TypeError: Cannot use value of type null as class constant name
TypeError: Cannot use value of type float as class constant name
TypeError: Cannot use value of type bool as class constant name
TypeError: Cannot use value of type array as class constant name
TypeError: Cannot use value of type object as class constant name
string(3) "bar"
Error: Undefined constant Foo::NOPE
Error: Undefined constant Foo::
string(3) "bar"
string(3) "bar""##, 0);
}

#[test]
fn cc_b() {
    check(r##"class Foo { const BAR="bar"; } try { var_dump(Foo::{"class"}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } enum E { case A; } $n = "A"; var_dump(E::{$n}); try { var_dump(E::{7}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Undefined constant Foo::class
enum(E::A)
TypeError: Cannot use value of type int as class constant name"##, 0);
}

#[test]
fn cc_c() {
    check(r##"try { echo Nope::{5}; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { echo Nope::{[]}; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Class "Nope" not found
Error: Class "Nope" not found"##, 0);
}
