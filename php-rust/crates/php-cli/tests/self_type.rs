//! S-195 (03/12): `self` as a declared type is enforced.
//!
//! The pin never checked `self`: `$c->same(1)` passed where PHP throws a
//! TypeError, and the same held for `?self`, `self|int`, a `: self` return
//! and a `self` property. PHP resolves `self` to the declaring class at
//! compile time, so the message names that class. Not covered (still
//! unenforced, named apertures): `self` in a trait method or a closure, and
//! `parent`. Expected output = the oracle's (php 8.5.7 CLI), same script.
use std::process::{Command, Stdio};

#[test]
fn self_as_a_declared_type_is_checked_against_the_declaring_class() {
    let script = "class C { public ?self $p = null; function same(self $o) { return 'ok'; } static function st(?self $o) { return 'ok'; } function d(self|int $o) { return 'ok'; } function r($v): self { return $v; } } class D extends C {} class Q extends C { function me(self $o) { return 'ok'; } } class X {} class K { function __construct(public ?self $next = null) {} } enum E { case A; function is(self $o) { return 'ok'; } } trait T { function tt(self $o) { return 'ok'; } } class U { use T; } function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : $r, \"\\n\"; } catch (TypeError $e) { echo explode(', called', $e->getMessage())[0], \"\\n\"; } } $c = new C; t(fn() => $c->same(new C)); t(fn() => $c->same(new D)); t(fn() => $c->same(new X)); t(fn() => $c->same(1)); t(fn() => $c->same('s')); t(fn() => $c->same(null)); t(fn() => C::st(null)); t(fn() => C::st(new X)); t(fn() => $c->d(3)); t(fn() => $c->d(new D)); t(fn() => $c->d(new X)); t(fn() => $c->d('x')); t(fn() => (new Q)->me(new C)); t(fn() => (new Q)->me(new Q)); t(fn() => (new D)->same(new X)); t(fn() => $c->r(new D)); t(fn() => $c->r(new X)); t(fn() => new K(new K)); t(fn() => new K(new X)); t(fn() => E::A->is(E::A)); t(fn() => E::A->is(new X)); t(fn() => (new U)->tt(new U)); t(function() use ($c) { $c->p = new D; return 'set'; }); t(function() use ($c) { $c->p = new X; return 'set'; }); $g = Closure::bind(function(self $o) { return 'ok'; }, null, C::class); t(fn() => $g(new C));";
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = "ok\nok\nC::same(): Argument #1 ($o) must be of type C, X given\nC::same(): Argument #1 ($o) must be of type C, int given\nC::same(): Argument #1 ($o) must be of type C, string given\nC::same(): Argument #1 ($o) must be of type C, null given\nok\nC::st(): Argument #1 ($o) must be of type ?C, X given\nok\nok\nC::d(): Argument #1 ($o) must be of type C|int, X given\nC::d(): Argument #1 ($o) must be of type C|int, string given\nQ::me(): Argument #1 ($o) must be of type Q, C given\nok\nC::same(): Argument #1 ($o) must be of type C, X given\nD\nC::r(): Return value must be of type C, X returned\nK\nK::__construct(): Argument #1 ($next) must be of type ?K, X given\nok\nE::is(): Argument #1 ($o) must be of type E, X given\nok\nset\nCannot assign X to property C::$p of type ?C\nok";
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected.trim_end());
}
