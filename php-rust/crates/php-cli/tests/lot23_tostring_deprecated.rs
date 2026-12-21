//! S-195, lot 23: `#[\Deprecated]` on `__toString` is reported by the implicit conversions too (cast, interpolation, concatenation, echo).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ts_cast() {
    check(r##"class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; $s = (string)$r; echo $s, "\n";"##, r##"Deprecated: Method K::__toString() is deprecated in Command line code on line 1
k"##, 0);
}

#[test]
fn ts_interp() {
    check(r##"class K { #[\Deprecated("why")] public function __toString(): string { return "k"; } } $r = new K; echo "[$r]\n";"##, r##"Deprecated: Method K::__toString() is deprecated, why in Command line code on line 1
[k]"##, 0);
}

#[test]
fn ts_concat() {
    check(r##"class K { #[\Deprecated(since: "1.0")] public function __toString(): string { return "k"; } } $r = new K; $s = $r . "x"; echo $s, "\n";"##, r##"Deprecated: Method K::__toString() is deprecated since 1.0 in Command line code on line 1
kx"##, 0);
}

#[test]
fn ts_echo() {
    check(r##"class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; echo $r; echo "\n"; print $r;"##, r##"Deprecated: Method K::__toString() is deprecated in Command line code on line 1
k

Deprecated: Method K::__toString() is deprecated in Command line code on line 1
k"##, 0);
}

#[test]
fn ts_handler() {
    check(r##"set_error_handler(function($n, $m) { echo "H:$m\n"; return true; }); class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; echo (string)$r ?: "", "\n";"##, r##"H:Method K::__toString() is deprecated
k"##, 0);
}

#[test]
fn ts_throw() {
    check(r##"set_error_handler(function($n, $m, $f, $l) { throw new ErrorException($m, 0, $n, $f, $l); }); class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; try { (string)$r ?: ""; } catch (ErrorException $e) { echo get_class($e), ":", $e->getMessage(), ":", $e->getLine(), "\n"; }"##, r##"ErrorException:Method K::__toString() is deprecated:1"##, 0);
}

#[test]
fn ts_child() {
    check(r##"class K { #[\Deprecated] public function __toString(): string { return "k"; } } class L extends K {} $r = new L; echo "$r\n";"##, r##"Deprecated: Method K::__toString() is deprecated in Command line code on line 1
k"##, 0);
}

#[test]
fn ts_plain() {
    check(r##"class K { public function __toString(): string { return "k"; } } $r = new K; echo "$r\n", (string)$r, "\n";"##, r##"k
k"##, 0);
}

#[test]
fn ts_compare() {
    check(r##"class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; var_dump($r == "k", "k" == $r);"##, r##"Deprecated: Method K::__toString() is deprecated in Command line code on line 1

Deprecated: Method K::__toString() is deprecated in Command line code on line 1
bool(true)
bool(true)"##, 0);
}

#[test]
fn ts_key() {
    check(r##"class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; $a = ["k" => 1]; var_dump(array_key_exists((string)$r, $a), implode(",", [$r, $r]));"##, r##"Deprecated: Method K::__toString() is deprecated in Command line code on line 1

Deprecated: Method K::__toString() is deprecated in Command line code on line 1

Deprecated: Method K::__toString() is deprecated in Command line code on line 1
bool(true)
string(3) "k,k""##, 0);
}
