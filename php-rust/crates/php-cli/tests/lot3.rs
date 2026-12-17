//! S-195, lot 3: the handle of a generator destroyed while suspended goes back after what its frame held, the
//! handle of the engine's internal iterator (cure 131), and the Deprecated / Warning diagnostics of compilation
//! ("_" as a class-like name, implicitly nullable and optional-before-required parameters, non-public magic methods).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot3_gen_a() {
    check(r##"class A {} function mk() { return (function () { try { yield 1; yield 2; } finally { $x = new A; echo "fin "; } })(); } $g = mk(); $g->current(); unset($g); var_dump(new A);"##, r##"fin object(A)#2 (0) {
}"##, 0);
}

#[test]
fn lot3_gen_b() {
    check(r##"class A {} function mk() { return (function () { yield 1; yield 2; })(); } $g = mk(); $g->current(); unset($g); var_dump(new A);"##, r##"object(A)#2 (0) {
}"##, 0);
}

#[test]
fn lot3_gen_c() {
    check(r##"class A {} function gen() { $l = new A; try { yield 1; yield 2; } finally { $x = new A; echo "fin "; } } $g = gen(); $g->current(); unset($g); var_dump(new A, new A, new A);"##, r##"fin object(A)#1 (0) {
}
object(A)#3 (0) {
}
object(A)#2 (0) {
}"##, 0);
}

#[test]
fn lot3_gen_d() {
    check(r##"class A {} $t = function () { $g = (function () { try { yield 1; yield 2; } finally { $c = static function () {}; $c->bindTo(null); echo "fin "; } })(); $g->current(); unset($g); return "ok"; }; echo $t(), "\n"; var_dump(new A, new A);"##, r##"fin ok
object(A)#3 (0) {
}
object(A)#2 (0) {
}"##, 0);
}

#[test]
fn lot3_gen_e() {
    check(r##"class A {} function gen() { yield 1; } (function () { yield 1; })(); var_dump(new A); gen(); var_dump(new A); $g = gen(); unset($g); var_dump(new A); $h = (function () { yield 1; })(); unset($h); var_dump(new A, new A);"##, r##"object(A)#1 (0) {
}
object(A)#1 (0) {
}
object(A)#1 (0) {
}
object(A)#2 (0) {
}
object(A)#1 (0) {
}"##, 0);
}

#[test]
fn lot3_gen_f() {
    check(r##"class A {} function mk() { return (function () { try { yield 1; } finally { $x = new A; $y = new A; echo "fin "; } })(); } $g = mk(); $g->current(); unset($g); var_dump(new A, new A, new A);"##, r##"fin object(A)#2 (0) {
}
object(A)#1 (0) {
}
object(A)#4 (0) {
}"##, 0);
}

#[test]
fn lot3_iter_a() {
    check(r##"class DI implements Iterator { private $i = 0; function current(): mixed { return $this->i; } function key(): mixed { return $this->i; } function next(): void { $this->i++; } function rewind(): void { $this->i = 0; } function valid(): bool { return $this->i < 2; } } class A {} foreach (new DI as $v) { $o = new A; var_dump($o); unset($o); } var_dump(new A);"##, r##"object(A)#3 (0) {
}
object(A)#3 (0) {
}
object(A)#2 (0) {
}"##, 0);
}

#[test]
fn lot3_cw_a() {
    check(r##"class _ {} echo "ok\n"; interface I_ {} enum E_ {} trait T_ {}"##, r##"Deprecated: Using "_" as a class name is deprecated since 8.4 in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_b() {
    check(r##"class A {} function f(A $v = null) { var_dump($v); } f(); $c = function (int $v = null) {}; $d = fn(string $s = null) => 1; class M { function m(array $v = null) {} } echo "ok\n";"##, r##"Deprecated: f(): Implicitly marking parameter $v as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: {closure:Command line code:1}(): Implicitly marking parameter $v as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: {closure:Command line code:1}(): Implicitly marking parameter $s as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: M::m(): Implicitly marking parameter $v as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
NULL
ok"##, 0);
}

#[test]
fn lot3_cw_c() {
    check(r##"function test($a = [], $b) {} function t2(?int $a = null, $b) {} function t3(int $a = null, $b) {} function t4($a = 1, $b = 2, $c) {} $f = function ($x = 1, $y) {}; class K { function m($a = 1, $b) {} } function t5(int|null $a = null, $b) {} function t6(mixed $a = null, $b) {} echo "ok\n";"##, r##"Deprecated: test(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Deprecated: t2(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Deprecated: t3(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: t4(): Optional parameter $a declared before required parameter $c is implicitly treated as a required parameter in Command line code on line 1

Deprecated: t4(): Optional parameter $b declared before required parameter $c is implicitly treated as a required parameter in Command line code on line 1

Deprecated: {closure:Command line code:1}(): Optional parameter $x declared before required parameter $y is implicitly treated as a required parameter in Command line code on line 1

Deprecated: K::m(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Deprecated: t5(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Deprecated: t6(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_d() {
    check(r##"class foo { private function __unset($a) {} protected function __isset($a) {} private function __get($a) {} private function __set($a, $b) {} private function __call($a, $b) {} private static function __callStatic($a, $b) {} private function __invoke() {} protected function __debugInfo() {} private function __serialize(): array { return []; } private function __unserialize(array $d): void {} private static function __set_state(array $a) {} private function __sleep() {} private function __wakeup() {} private function __clone() {} private function __construct() {} private function __destruct() {} } echo "ok\n";"##, r##"Warning: The magic method foo::__unset() must have public visibility in Command line code on line 1

Warning: The magic method foo::__isset() must have public visibility in Command line code on line 1

Warning: The magic method foo::__get() must have public visibility in Command line code on line 1

Warning: The magic method foo::__set() must have public visibility in Command line code on line 1

Warning: The magic method foo::__call() must have public visibility in Command line code on line 1

Warning: The magic method foo::__callStatic() must have public visibility in Command line code on line 1

Warning: The magic method foo::__invoke() must have public visibility in Command line code on line 1

Warning: The magic method foo::__debugInfo() must have public visibility in Command line code on line 1

Warning: The magic method foo::__serialize() must have public visibility in Command line code on line 1

Warning: The magic method foo::__unserialize() must have public visibility in Command line code on line 1

Warning: The magic method foo::__set_state() must have public visibility in Command line code on line 1

Warning: The magic method foo::__sleep() must have public visibility in Command line code on line 1

Warning: The magic method foo::__wakeup() must have public visibility in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_e() {
    check(r##"class A {} function f1(?int $a = null) {} function f2(int|null $a = null) {} function f3(mixed $a = null) {} function f4(null|A $a = null) {} function f5(int|string $a = null) {} function f6(A $a = NULL) {} function f8(callable $a = null) {} function f9(iterable $a = null) {} function f10(int $a = \null) {} function f11(int $a = (null)) {} echo "ok\n";"##, r##"Deprecated: f5(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: f6(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: f8(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: f9(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: f10(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: f11(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_f() {
    check(r##"namespace N\M; function f(int $a = null, $b) {} class K { function m(K $k = null) {} static function s($a = 1, $b) {} } echo "ok\n";"##, r##"Deprecated: N\M\f(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: N\M\K::m(): Implicitly marking parameter $k as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: N\M\K::s(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_g() {
    check(r##"function outer() { $c = function (int $a = null) { return fn(string $s = null) => 1; }; return $c; } class K { function m() { return function ($a = 1, $b) {}; } } echo "ok\n";"##, r##"Deprecated: {closure:outer():1}(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: {closure:{closure:outer():1}:1}(): Implicitly marking parameter $s as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: {closure:K::m():1}(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_h() {
    check(r##"class P { function __construct(public ?int $a = null, public int $b = 1, $c = 2, $d) {} } echo "ok\n"; function f($a = 1, ...$rest) {} function g($a = 1, $b, ...$rest) {} function h(int $a = null, ...$r) {} "##, r##"Deprecated: P::__construct(): Optional parameter $a declared before required parameter $d is implicitly treated as a required parameter in Command line code on line 1

Deprecated: P::__construct(): Optional parameter $b declared before required parameter $d is implicitly treated as a required parameter in Command line code on line 1

Deprecated: P::__construct(): Optional parameter $c declared before required parameter $d is implicitly treated as a required parameter in Command line code on line 1

Deprecated: g(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Deprecated: h(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_i() {
    check(r##"interface I { function m(int $a = null); } abstract class Ab { abstract function n($a = 1, $b); } trait T { function t(array $a = null) {} } enum E { case X; function e(int $a = null) {} } echo "ok\n";"##, r##"Deprecated: I::m(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: Ab::n(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Deprecated: T::t(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: E::e(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_j() {
    check(r##"class P {} interface I {} $o = new class extends P { function m(int $a = null) { return function (int $b = null) {}; } protected function __isset($n) {} }; $p = new class implements I { function m(int $a = null) {} }; echo "ok\n";"##, r##"Deprecated: P@anonymous(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Deprecated: {closure:P@anonymous(): Implicitly marking parameter $b as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1

Warning: The magic method P@anonymous::__isset() must have public visibility in Command line code on line 1

Deprecated: I@anonymous(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
ok"##, 0);
}

#[test]
fn lot3_cw_k() {
    check(r##"try { assert(0 && ($a = function (int $b = null, $c) { return "${x}"; })); } catch (\Throwable $e) { echo get_class($e), "\n"; } \assert(true || fn(int $z = null) => 1); function real(int $q = null) {} echo "ok\n";"##, r##"Deprecated: real(): Implicitly marking parameter $q as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
AssertionError
ok"##, 0);
}

#[test]
fn lot3_cw_l() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class A {} var_dump(class_alias("A", "_")); var_dump(class_alias("A", "_"));"##, r##"[8192] Using "_" as a class alias is deprecated since 8.4
bool(true)
[8192] Using "_" as a class alias is deprecated since 8.4
[2] Cannot redeclare class _ (previously declared in Command line code:1)
bool(false)"##, 0);
}

#[test]
fn lot3_cw_m() {
    check(r##"interface X {} interface Y {} class Z implements X, Y {} function foo(X&Y $v = null) { var_dump($v); } foo(null); foo(new Z);"##, r##"Deprecated: foo(): Implicitly marking parameter $v as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
NULL
object(Z)#1 (0) {
}"##, 0);
}

#[test]
fn lot3_cw_n() {
    check(r##"function test(false $v = null) { var_dump($v); } test(); test(false);"##, r##"Deprecated: test(): Implicitly marking parameter $v as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
NULL
bool(false)"##, 0);
}

#[test]
fn lot3_cw_o() {
    check(r##"set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); eval("function ef(int \$a = null, \$b) {} class _ {} class Q { private function __call(\$a, \$b) {} } echo \"e\\n\";"); echo "ok\n";"##, r##"[8192] ef(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead
[8192] Using "_" as a class name is deprecated since 8.4
[2] The magic method Q::__call() must have public visibility
e
ok"##, 0);
}
