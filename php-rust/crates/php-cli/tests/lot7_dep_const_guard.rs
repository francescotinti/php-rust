//! S-195, lot 7: a constant read inside the arguments of its own #[\Deprecated] reports nothing (recursion guard).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot7dg_dg_a() {
    check(r##"class Clazz { #[\Deprecated(self::TEST)] public const TEST = "from itself"; #[\Deprecated(Clazz::T4)] public const T4 = "named"; #[\Deprecated] public const T2 = "x"; #[\Deprecated(self::T2)] public const T3 = "y"; } echo Clazz::TEST, "\n"; echo Clazz::T4, "\n"; echo Clazz::T3, "\n"; echo Clazz::TEST, "\n"; echo constant("Clazz::TEST"), "\n";"##, r##"Deprecated: Constant Clazz::TEST is deprecated, from itself in Command line code on line 1
from itself

Deprecated: Constant Clazz::T4 is deprecated, named in Command line code on line 1
named

Deprecated: Constant Clazz::T2 is deprecated in Command line code on line 1

Deprecated: Constant Clazz::T3 is deprecated, x in Command line code on line 1
y

Deprecated: Constant Clazz::TEST is deprecated, from itself in Command line code on line 1
from itself

Deprecated: Constant Clazz::TEST is deprecated, from itself in Command line code on line 1
from itself"##, 0);
}

#[test]
fn lot7dg_dg_b() {
    check(r##"#[\Deprecated(TEST)] const TEST = "from itself"; echo TEST, "\n"; #[\Deprecated] const T2 = "a"; #[\Deprecated(T2)] const T3 = "b"; echo T3, "\n"; echo TEST, "\n";"##, r##"Deprecated: Constant TEST is deprecated, from itself in Command line code on line 1
from itself

Deprecated: Constant T2 is deprecated in Command line code on line 1

Deprecated: Constant T3 is deprecated, a in Command line code on line 1
b

Deprecated: Constant TEST is deprecated, from itself in Command line code on line 1
from itself"##, 0);
}

#[test]
fn lot7dg_dg_c() {
    check(r##"set_error_handler(function ($n, $s) { throw new Exception($s); }); #[\Deprecated(TEST)] const TEST = "from itself"; try { echo TEST; } catch (Exception $e) { echo "Caught: ", $e->getMessage(), "\n"; } try { echo TEST; } catch (Exception $e) { echo "Caught: ", $e->getMessage(), "\n"; } class C { #[\Deprecated(self::K)] const K = "k"; } try { echo C::K; } catch (Exception $e) { echo "Caught: ", $e->getMessage(), "\n"; } try { echo C::K; } catch (Exception $e) { echo "Caught: ", $e->getMessage(), "\n"; }"##, r##"Caught: Constant TEST is deprecated, from itself
Caught: Constant TEST is deprecated, from itself
Caught: Constant C::K is deprecated, k
Caught: Constant C::K is deprecated, k"##, 0);
}
