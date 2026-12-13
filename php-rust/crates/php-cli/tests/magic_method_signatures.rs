//! S-195, S-195 cure 99: zend_check_magic_method_implementation judges the signature of a magic method while compiling
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn magic_sig_0() {
    check(r##"class C { function __get($a, $b) {} }"##, r##"
Fatal error: Method C::__get() must take exactly 1 argument in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_1() {
    check(r##"class C { function __get(&$a) {} }"##, r##"
Fatal error: Method C::__get() cannot take arguments by reference in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_2() {
    check(r##"class C { static function __get($a) {} }"##, r##"
Fatal error: Method C::__get() cannot be static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_3() {
    check(r##"class C { function __get(int $a) {} }"##, r##"
Fatal error: C::__get(): Parameter #1 ($a) must be of type string when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_4() {
    check(r##"class C { function __get(?string $a) { } } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_5() {
    check(r##"class C { function __get(mixed $a) {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_6() {
    check(r##"class C { function __set($a) {} }"##, r##"
Fatal error: Method C::__set() must take exactly 2 arguments in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_7() {
    check(r##"class C { function __set($a, &$b) {} }"##, r##"
Fatal error: Method C::__set() cannot take arguments by reference in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_8() {
    check(r##"class C { function __set($a, $b): int {} }"##, r##"
Fatal error: C::__set(): Return type must be void when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_9() {
    check(r##"class C { function __set($a, $b): void {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_10() {
    check(r##"class C { function __set(array $a, $b) {} }"##, r##"
Fatal error: C::__set(): Parameter #1 ($a) must be of type string when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_11() {
    check(r##"class C { function __unset($a): bool {} }"##, r##"
Fatal error: C::__unset(): Return type must be void when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_12() {
    check(r##"class C { function __isset($a): int {} }"##, r##"
Fatal error: C::__isset(): Return type must be bool when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_13() {
    check(r##"class C { function __isset($a): ?bool {} }"##, r##"
Fatal error: C::__isset(): Return type must be bool when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_14() {
    check(r##"class C { function __isset($a): false {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_15() {
    check(r##"class C { function __call($a) {} }"##, r##"
Fatal error: Method C::__call() must take exactly 2 arguments in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_16() {
    check(r##"class C { static function __call($a, $b) {} }"##, r##"
Fatal error: Method C::__call() cannot be static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_17() {
    check(r##"class C { function __call($a, string $b) {} }"##, r##"
Fatal error: C::__call(): Parameter #2 ($b) must be of type array when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_18() {
    check(r##"class C { function __call($a, iterable $b) {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_19() {
    check(r##"class C { function __call($a, ...$b) {} }"##, r##"
Fatal error: Method C::__call() must take exactly 2 arguments in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_20() {
    check(r##"class C { function __callStatic($a, $b) {} }"##, r##"
Fatal error: Method C::__callStatic() must be static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_21() {
    check(r##"class C { static function __callstatic($a) {} }"##, r##"
Fatal error: Method C::__callstatic() must take exactly 2 arguments in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_22() {
    check(r##"class C { static function __callStatic($a, int $b) {} }"##, r##"
Fatal error: C::__callStatic(): Parameter #2 ($b) must be of type array when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_23() {
    check(r##"class C { function __toString($a) {} }"##, r##"
Fatal error: Method C::__toString() cannot take arguments in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_24() {
    check(r##"class C { function __toString(): int {} }"##, r##"
Fatal error: C::__toString(): Return type must be string when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_25() {
    check(r##"class C { function __toString(): string|Stringable {} }"##, r##"
Fatal error: C::__toString(): Return type must be string when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_26() {
    check(r##"class C { function __toString(): never { throw new E; } } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_27() {
    check(r##"class C { function __toString(): mixed {} }"##, r##"
Fatal error: C::__toString(): Return type must be string when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_28() {
    check(r##"class C { function __toString(): static {} }"##, r##"
Fatal error: C::__toString(): Return type must be string when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_29() {
    check(r##"class C { function __debugInfo(): int {} }"##, r##"
Fatal error: C::__debugInfo(): Return type must be ?array when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_30() {
    check(r##"class C { function __debugInfo(): ?array { return []; } } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_31() {
    check(r##"class C { function __serialize(): int {} }"##, r##"
Fatal error: C::__serialize(): Return type must be array when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_32() {
    check(r##"class C { function __unserialize(int $a) {} }"##, r##"
Fatal error: C::__unserialize(): Parameter #1 ($a) must be of type array when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_33() {
    check(r##"class C { function __unserialize($a): int {} }"##, r##"
Fatal error: C::__unserialize(): Return type must be void when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_34() {
    check(r##"class C { function __set_state($a) {} }"##, r##"
Fatal error: Method C::__set_state() must be static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_35() {
    check(r##"class C { static function __set_state(int $a) {} }"##, r##"
Fatal error: C::__set_state(): Parameter #1 ($a) must be of type array when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_36() {
    check(r##"class C { static function __set_state($a): int {} }"##, r##"
Fatal error: C::__set_state(): Return type must be object when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_37() {
    check(r##"class C { static function __set_state($a): C {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_38() {
    check(r##"class C { static function __set_state($a): static {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_39() {
    check(r##"class C { static function __set_state($a): object|null {} }"##, r##"
Fatal error: C::__set_state(): Return type must be object when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_40() {
    check(r##"class C { static function __invoke() {} }"##, r##"
Fatal error: Method C::__invoke() cannot be static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_41() {
    check(r##"class C { function __sleep(): int {} }"##, r##"
Fatal error: C::__sleep(): Return type must be array when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_42() {
    check(r##"class C { function __wakeup(): int {} }"##, r##"
Fatal error: C::__wakeup(): Return type must be void when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_43() {
    check(r##"class C { static function __construct() {} }"##, r##"
Fatal error: Method C::__construct() cannot be static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_44() {
    check(r##"class C { function __construct(): void {} }"##, r##"
Fatal error: Method C::__construct() cannot declare a return type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_45() {
    check(r##"class C { function __destruct($a) {} }"##, r##"
Fatal error: Method C::__destruct() cannot take arguments in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_46() {
    check(r##"class C { function __destruct(): void {} }"##, r##"
Fatal error: Method C::__destruct() cannot declare a return type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_47() {
    check(r##"class C { static function __clone() {} }"##, r##"
Fatal error: Method C::__clone() cannot be static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_48() {
    check(r##"class C { function __clone(): int {} }"##, r##"
Fatal error: C::__clone(): Return type must be void when declared in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_49() {
    check(r##"class C { function __clone(): void {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_50() {
    check(r##"namespace N; class C { function __GET() {} }"##, r##"
Fatal error: Method N\C::__GET() must take exactly 1 argument in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_51() {
    check(r##"$o = new class { function __get() {} };"##, r##"
Fatal error: Method class@anonymous::__get() must take exactly 1 argument in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_52() {
    check(r##"interface I { function __get(); }"##, r##"
Fatal error: Method I::__get() must take exactly 1 argument in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_53() {
    check(r##"trait T { function __get() {} }"##, r##"
Fatal error: Method T::__get() must take exactly 1 argument in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_54() {
    check(r##"abstract class C { abstract function __get(); }"##, r##"
Fatal error: Method C::__get() must take exactly 1 argument in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_55() {
    check(r##"class C { function __get() { break; } }"##, r##"
Fatal error: 'break' not in the 'loop' or 'switch' context in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_56() {
    check(r##"class C { function __get(int|int $a, $b) {} }"##, r##"
Fatal error: Duplicate type int is redundant in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn magic_sig_57() {
    check(r##"class C { function __foo($a, $b, $c) {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_58() {
    check(r##"function __get() {} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn magic_sig_59() {
    check(r##"enum E { case A; function __get() {} }"##, r##"
Fatal error: Method E::__get() must take exactly 1 argument in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
