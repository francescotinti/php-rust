//! S-195 (04/12): under `strict_types` an int passed to a union that has `float` but no `int`
//! is widened to float (the one conversion strict mode allows), for parameters, promoted
//! properties, defaults and property writes. The pin rejected it with a TypeError
//! (`A|float`, `float|string`), and since s192 also `self|float`. Found by the closing review of
//! S-195. Expected output = the oracle's (php 8.5.7 CLI), same script.
use std::process::{Command, Stdio};

#[test]
fn strict_mode_widens_an_int_to_the_float_member_of_a_union() {
    let script = "declare(strict_types=1); class A { public self|float $p = 0.0; function f(self|float $x) { return $x; } function k(float|string $x) { return $x; } function n(A|float|null $x) { return $x; } function b(float|bool $x) { return $x; } function s(self|string $x) { return $x; } } class D { function __construct(public self|float $q = 1) {} } function t($f) { try { var_export($f()); echo PHP_EOL; } catch (TypeError $e) { echo explode(', called', $e->getMessage())[0], PHP_EOL; } } $a = new A; t(fn() => $a->f(5)); t(fn() => $a->k(5)); t(fn() => $a->n(7)); t(fn() => $a->b(2)); t(fn() => $a->s(5)); t(fn() => $a->f('x')); t(function() use ($a) { $a->p = 5; return $a->p; }); t(fn() => (new D)->q); t(fn() => (new D(3))->q);";
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = "5.0\n5.0\n7.0\n2.0\nA::s(): Argument #1 ($x) must be of type A|string, int given\nA::f(): Argument #1 ($x) must be of type A|float, string given\n5.0\n1.0\n3.0";
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Through a reference the widening does not apply: Zend allows no conversion through a reference held by a typed
/// property, and the argument is refused as before the cure (found by the two pre-pin reviews: earlier forms wrote
/// `1.0` into `int`, `int|float` and `mixed` properties). Cases where the oracle does widen through an untyped
/// reference are a named residue, not covered here.
#[test]
fn the_widening_is_not_applied_through_a_reference() {
    let script = "declare(strict_types=1); class A { public int $i = 1; public ?int $ni = 1; public int|float $if = 1; public mixed $m = 1; public float|string $fs = 1.5; } function br(float|string &$x) { return $x; } function t($f) { try { var_export($f()); echo PHP_EOL; } catch (TypeError $e) { echo explode(', called', $e->getMessage())[0], PHP_EOL; } } t(function() { $o = new A; br($o->i); return $o->i; }); t(function() { $o = new A; br($o->ni); return $o->ni; }); t(function() { $o = new A; $r = &$o->i; br($r); return $o->i; }); t(function() { $o = new A; br($o->if); return $o->if; }); t(function() { $o = new A; br($o->m); return $o->m; }); t(function() { $o = new A; br($o->fs); return $o->fs; }); $o = new A; try { br($o->if); } catch (TypeError $e) {} var_dump($o->if, $o->i);";
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = "br(): Argument #1 ($x) must be of type string|float, int given\nbr(): Argument #1 ($x) must be of type string|float, int given\nbr(): Argument #1 ($x) must be of type string|float, int given\nbr(): Argument #1 ($x) must be of type string|float, int given\nbr(): Argument #1 ($x) must be of type string|float, int given\n1.5\nint(1)\nint(1)";
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
