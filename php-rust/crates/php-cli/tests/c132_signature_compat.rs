//! S-195, lot 20 (cure 132): inheritance signature compatibility — «Declaration of B::m() must be compatible with A::m()», at the point where Zend links the class; the valid forms stay silent.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn sig_v01() {
    check(r##"class P{} class C extends P{} class A{function m(): P{return new P;}} class B extends A{function m(): C{return new C;}} echo get_class((new B)->m());"##, r##"C"##, 0);
}

#[test]
fn sig_v02() {
    check(r##"class P{} class C extends P{} class A{function m(C $x){}} class B extends A{function m(P $x){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v03() {
    check(r##"class A{function m($a){}} class B extends A{function m($a, $b = 1, ...$r){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v06() {
    check(r##"class A{function m(int $a){}} class B extends A{function m(?int $a){}} class C extends B{function m(int|string|null $a = null){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v08() {
    check(r##"class A{function m(): iterable{}} class B extends A{function m(): array{}} class C extends A{function m(): Traversable{}} class D extends A{function m(): ArrayIterator{}} class E extends A{function m(): Generator{yield 1;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v10() {
    check(r##"class A{function m(): self{return $this;} function n(self $x){}} class B extends A{function m(): self{return $this;} function n(parent $x){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v11() {
    check(r##"class A{function __construct(int $a){}} class B extends A{function __construct(string $a, $b){}} class C extends B{function __construct(){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v12() {
    check(r##"class A{private function m(int $a): int{return 1;}} class B extends A{function m(string $a, $b): string{return "";}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v15() {
    check(r##"interface I{function m(int $a): ?I;} abstract class A implements I{} class B extends A{function m(int|float $a): B{return $this;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v20() {
    check(r##"class S{function __toString(){return "";}} class A{function m(): Stringable{return new S;} function n(): string|Stringable{return "";}} class B extends A{function m(): S{return new S;} function n(): S{return new S;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v21() {
    check(r##"enum E{case X;} enum F: int{case Y=1;} class A{function m(): UnitEnum{return E::X;} function n(): BackedEnum{return F::Y;} function o(): UnitEnum{return F::Y;}} class B extends A{function m(): E{return E::X;} function n(): F{return F::Y;} function o(): F{return F::Y;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v22() {
    check(r##"class A{function m(): callable{return fn()=>1;} function n(Closure $c){}} class B extends A{function m(): Closure{return fn()=>1;} function n(callable $c){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v23() {
    check(r##"interface X{} interface Y{} class Z implements X, Y{} class A{function m(): X&Y{return new Z;} function n(Z $z){}} class B extends A{function m(): Z{return new Z;} function n(X&Y $z){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v24() {
    check(r##"interface X{} interface Y{} class Z implements X, Y{} class A{function m(): (X&Y)|int{return 1;}} class B extends A{function m(): Z|int{return 1;}} class C extends A{function m(): int{return 1;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v25() {
    check(r##"class A{function m(): Countable{return new ArrayObject;} function n(): Traversable{return new ArrayIterator([]);} function o(): Throwable{return new Exception;} function p(): Iterator{return new ArrayIterator([]);}} class B extends A{function m(): ArrayObject{return new ArrayObject;} function n(): ArrayObject{return new ArrayObject;} function o(): RuntimeException{return new RuntimeException;} function p(): Generator{yield 1;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v28() {
    check(r##"class A{static function m(int $a): int{return 1;}} class B extends A{static function m(int|string $a, $b = 0): int{return 2;}} echo B::m(1);"##, r##"2"##, 0);
}

#[test]
fn sig_v29() {
    check(r##"interface I{function m(int $a): string;} trait T{function m(int|float $a): string{return "t";}} class C implements I{use T;} echo (new C)->m(1);"##, r##"t"##, 0);
}

#[test]
fn sig_v30() {
    check(r##"trait T{abstract function m(int $a): self; abstract static function s(self $x);} class C{use T; function m(int|string $a): static{return $this;} static function s(object $x){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v32() {
    check(r##"interface I{function m(self $x): self;} class C implements I{function m(I $x): C{return $this;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v35() {
    check(r##"interface I{function m(array $a = [], $b = self::K, $c = PHP_INT_MAX); const K = 1;} $o = new class implements I{function m(array|ArrayAccess $a = [1], $b = 2, $c = 3, $d = 4){}}; echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v36() {
    check(r##"abstract class A{abstract function __construct(int $a);} class B extends A{function __construct(int|string $a, $b = 1){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v37() {
    check(r##"interface I{function __construct(int $a);} class P implements I{function __construct(int $a, $z = 0){}} class Q extends P{function __construct(?int $a = null){}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v40() {
    check(r##"interface I{function m(): static;} final class C implements I{function m(): self{return $this;}} final class D implements I{function m(): D{return $this;}} enum E implements I{case X; function m(): self{return $this;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v43() {
    check(r##"interface I{function m();} interface J extends I{function m(): int;} interface K extends J{function m(): int;} class C implements K{function m(): int{return 1;}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v44() {
    check(r##"class A implements IteratorAggregate{function getIterator(): Iterator{return new ArrayIterator([]);}} class B extends A{function getIterator(): ArrayIterator{return new ArrayIterator([]);}} class C implements Countable, ArrayAccess{function count(): int{return 0;} function offsetExists($o): bool{return false;} function offsetGet($o): mixed{return 1;} function offsetSet($o, $v): void{} function offsetUnset($o): void{}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_v45() {
    check(r##"class A extends Exception{function __construct($m = "", $c = 0, $p = null, $extra = 1){parent::__construct($m);}} class B extends ArrayObject{function offsetGet($k): mixed{return 1;} function count(): int{return 3;}} class D implements JsonSerializable{function jsonSerialize(): array{return [];}} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn sig_e01() {
    check(r##"echo "before\n"; class P{function m(): int{return 1;}} class Q extends P{function m(): string{return "";}} echo "ok";"##, r##"Fatal error: Declaration of Q::m(): string must be compatible with P::m(): int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e02() {
    check(r##"echo "before\n"; interface I{} class P implements I{function m(): int{return 1;}} class Q extends P{function m(): string{return "";}} echo "ok";"##, r##"before

Fatal error: Declaration of Q::m(): string must be compatible with P::m(): int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e03() {
    check(r##"echo "before\n"; trait T{} class P{function m(): int{return 1;}} class Q extends P{use T; function m(): string{return "";}} echo "ok";"##, r##"before

Fatal error: Declaration of Q::m(): string must be compatible with P::m(): int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e04() {
    check(r##"echo "before\n"; interface I{function m(int $a);} class Q implements I{function m(string $a){}} echo "ok";"##, r##"before

Fatal error: Declaration of Q::m(string $a) must be compatible with I::m(int $a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e05() {
    check(r##"echo "before\n"; interface I{function m(int $a);} interface J extends I{function m(string $a);} echo "ok";"##, r##"before

Fatal error: Declaration of J::m(string $a) must be compatible with I::m(int $a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e06() {
    check(r##"echo "before\n"; interface I{function m(int $a);} enum E implements I{case X; function m(string $a){}} echo "ok";"##, r##"before

Fatal error: Declaration of E::m(string $a) must be compatible with I::m(int $a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e07() {
    check(r##"echo "before\n"; trait T{abstract function m(int $a);} class Q{use T; function m(string $a){}} echo "ok";"##, r##"before

Fatal error: Declaration of Q::m(string $a) must be compatible with T::m(int $a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e08() {
    check(r##"echo "before\n"; if (true) { class P{function m(): int{return 1;}} } class Q extends P{function m(): string{return "";}} echo "ok";"##, r##"before

Fatal error: Declaration of Q::m(): string must be compatible with P::m(): int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e09() {
    check(r##"class A{function m($a, $b = [1,2], $c = "0123456789ab", $d = 1.5, $e = -3, $f = PHP_EOL, $g = A::class, $h = null, $i = true){}} class B extends A{function m(){}}"##, r##"Fatal error: Declaration of B::m() must be compatible with A::m($a, $b = [...], $c = '0123456789...', $d = 1.5, $e = -3, $f = PHP_EOL, $g = 'A', $h = null, $i = true) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e10() {
    check(r##"class A{function m(int|string|null $a, ?A $b, A|B|null $c, self $d, iterable $e, callable|array $f, int ...$r){}} class B extends A{function m(){}}"##, r##"Fatal error: Declaration of B::m() must be compatible with A::m(string|int|null $a, ?A $b, A|B|null $c, A $d, Traversable|array $e, callable|array $f, int ...$r) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e12() {
    check(r##"class A{function &m(?int $a = null): static|null{return $this;}} class B extends A{function m(?int $a = null): static|null{return $this;}}"##, r##"Fatal error: Declaration of B::m(?int $a = null): ?static must be compatible with & A::m(?int $a = null): ?static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e13() {
    check(r##"abstract class A{abstract function __construct(int $a);} class B extends A{function __construct(string $a){}}"##, r##"Fatal error: Declaration of B::__construct(string $a) must be compatible with A::__construct(int $a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e14() {
    check(r##"interface I{function __construct(int $a);} class P implements I{function __construct(int $a){}} class Q extends P{function __construct(string $a){}}"##, r##"Fatal error: Declaration of Q::__construct(string $a) must be compatible with I::__construct(int $a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e15() {
    check(r##"class A{function m(int $a){}} class B extends A{function m(int &$a){}}"##, r##"Fatal error: Declaration of B::m(int &$a) must be compatible with A::m(int $a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e16() {
    check(r##"class A{function m(int ...$a){}} class B extends A{function m(int $a){}}"##, r##"Fatal error: Declaration of B::m(int $a) must be compatible with A::m(int ...$a) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e17() {
    check(r##"class A{function m(): int{return 1;}} class B extends A{function m(){}}"##, r##"Fatal error: Declaration of B::m() must be compatible with A::m(): int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e18() {
    check(r##"class A{function m(): static{return $this;}} class B extends A{function m(): self{return $this;}}"##, r##"Fatal error: Declaration of B::m(): B must be compatible with A::m(): static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e19() {
    check(r##"class A{function m(): void{}} class B extends A{function m(): null{return null;}}"##, r##"Fatal error: Declaration of B::m(): null must be compatible with A::m(): void in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e20() {
    check(r##"class A{function m(): int{return 1;}} $o = new class extends A{function m(): string{return "";}};"##, r##"Fatal error: Declaration of A@anonymous::m(): string must be compatible with A::m(): int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e21() {
    check(r##"class A{function m($a = 1, $b){}} class B extends A{function m($a){}}"##, r##"Deprecated: A::m(): Optional parameter $a declared before required parameter $b is implicitly treated as a required parameter in Command line code on line 1

Fatal error: Declaration of B::m($a) must be compatible with A::m($a, $b) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn sig_e22() {
    check(r##"trait T{abstract private function m(self $x): self;} class C{use T; private function m(int $x): int{return 1;}}"##, r##"Fatal error: Declaration of C::m(int $x): int must be compatible with T::m(C $x): C in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
