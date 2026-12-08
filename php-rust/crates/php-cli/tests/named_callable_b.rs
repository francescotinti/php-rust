//! S-195: teeth of the pre-pin reviews from round 31 on (continues `named_callable`, which sits at its LOC cap).
//! Expected output = the oracle's (php 8.5.7 CLI), same script.
use std::process::{Command, Stdio};

/// Reviewer round 31 (S-195): `m2_static_arrow_fn_holds_this` — no `$this` of the frame where Zend has none.
#[test]
fn the_thirty_first_review_static_arrow_fn_holds_this_stays_cured() {
    let script = r##"function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { function im(){return 'im:'.get_class($this);} function __call($n,$a){return "call:$n";} static function __callStatic($n,$a){return "cs:$n";}
  function a(){ return (static fn()=>static::magic(...))(); }
  function b(){ return (static fn()=>self::im(...))(); }
  function c(){ return (static fn()=>P::im(...))(); }
  function d(){ return (static fn()=>Closure::fromCallable([static::class,'im']))(); }
  function e(){ return (static fn()=>Closure::fromCallable('P::magic'))(); }
  function f(){ return (static function(){ return static::magic(...); })(); }
  function g(){ return (static fn()=>fn()=>static::magic(...))()(); }
  function h(){ return (static fn()=>P::magic())(); }
  function i(){ return (static fn()=>static::magic())(); }
  function j(){ return (static fn()=>call_user_func('P::magic'))(); }
  function k(){ return (static fn()=>is_callable([static::class,'im']))(); } }
foreach(range('a','k') as $i=>$m) t($i+1, function() use($m){ $r=(new P)->$m(); return $r instanceof Closure ? $r() : $r; });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 "cs:magic"
#2 Error: Non-static method P::im() cannot be called statically
#3 Error: Non-static method P::im() cannot be called statically
#4 TypeError: Failed to create closure from callable: non-static method P::im() cannot be called statically
#5 "cs:magic"
#6 "cs:magic"
#7 "cs:magic"
#8 "cs:magic"
#9 "cs:magic"
#10 "cs:magic"
#11 false"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 31 (S-195): `m3_named_parent_call_scope` — no `$this` of the frame where Zend has none.
#[test]
fn the_thirty_first_review_named_parent_call_scope_stays_cured() {
    let script = r##"function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { function im(){return 'im:'.get_class($this);}
  function tin($w){ return match($w){ 1=>Closure::fromCallable([static::class,'im']), 2=>Closure::fromCallable(static::class.'::im'), 3=>Closure::fromCallable(['K','im']), 4=>static::im(...), 5=>K::im(...) }; } }
class K extends P { function pName($w){ return P::tin($w); } function par($w){ return parent::tin($w); } function slf($w){ return self::tin($w); } function ths($w){ return $this->tin($w); } }
foreach(['pName','par','slf','ths'] as $m) foreach([1,2,3,4,5] as $w) t("$m$w", fn()=>(new K)->$m($w)());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#pName1 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#pName2 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#pName3 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#pName4 "im:K"
#pName5 "im:K"
#par1 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#par2 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#par3 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#par4 "im:K"
#par5 "im:K"
#slf1 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#slf2 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#slf3 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#slf4 "im:K"
#slf5 "im:K"
#ths1 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#ths2 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#ths3 TypeError: Failed to create closure from callable: non-static method K::im() cannot be called statically
#ths4 "im:K"
#ths5 "im:K""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 32 (S-195): `m1_get_class_static_fn` — the scope and the called class are read where `$this` is gone.
#[test]
fn the_thirty_second_review_get_class_static_fn_stays_cured() {
    let script = r##"function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { 
  function a(){ return (static fn()=>get_class())(); }
  function b(){ return (static fn()=>array_map(fn($x)=>get_class(), [1]))(); }
  function c(){ return (static function(){ return get_class(); })(); }
  function d(){ return (fn()=>get_class())(); }
  static function e(){ return (static fn()=>get_class())(); }
  static function f(){ return (fn()=>get_class())(); }
  function g(){ return usort_cb(static fn()=>get_class()); }
}
function usort_cb($f){ return $f(); }
t('a', fn()=>(new P)->a()); t('b', fn()=>(new P)->b()); t('c', fn()=>(new P)->c()); t('d', fn()=>(new P)->d());
t('e', fn()=>P::e()); t('f', fn()=>P::f()); t('g', fn()=>(new P)->g());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#a [E8192:Calling get_class() without arguments is deprecated]"P"
#b [E8192:Calling get_class() without arguments is deprecated]["P"]
#c [E8192:Calling get_class() without arguments is deprecated]"P"
#d [E8192:Calling get_class() without arguments is deprecated]"P"
#e [E8192:Calling get_class() without arguments is deprecated]"P"
#f [E8192:Calling get_class() without arguments is deprecated]"P"
#g [E8192:Calling get_class() without arguments is deprecated]"P""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 32 (S-195): `m2_called_class_reflection` — the scope and the called class are read where `$this` is gone.
#[test]
fn the_thirty_second_review_called_class_reflection_stays_cured() {
    let script = r##"function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { static function sm(){ return 'sm:'.static::class; }
  function cc($f){ return (new ReflectionFunction($f))->getClosureCalledClass()?->name; }
  function a(){ return $this->cc([$this,'sm'](...)); }
  function b(){ return $this->cc($this->sm(...)); }
  function c(){ return $this->cc(static fn()=>1); }
  function d(){ return $this->cc(static function(){}); }
  function e(){ $k=new K; return $this->cc([$k,'sm'](...)); }
  function f(){ $k=new K; return $this->cc($k->sm(...)); }
  function g(){ return $this->cc(Closure::fromCallable([$this,'sm'])); }
  function h(){ return $this->cc(static::sm(...)); }
  function i(){ return $this->cc($this::sm(...)); }
  function j(){ $x=[$this,'sm']; return $this->cc($x(...)); }
  function k(){ return $this->cc(fn()=>1); }
}
class K extends P {}
function cc($f){ return (new ReflectionFunction($f))->getClosureCalledClass()?->name; }
foreach(['a','b','c','d','e','f','g','h','i','j','k'] as $m){ t("P$m", fn()=>(new P)->$m()); t("K$m", fn()=>(new K)->$m()); }
t('top1', fn()=>cc([new K,'sm'](...))); t('top2', fn()=>cc((new K)->sm(...)));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#Pa "P"
#Ka "K"
#Pb "P"
#Kb "K"
#Pc "P"
#Kc "K"
#Pd "P"
#Kd "K"
#Pe "K"
#Ke "K"
#Pf "K"
#Kf "K"
#Pg "P"
#Kg "K"
#Ph "P"
#Kh "K"
#Pi "P"
#Ki "K"
#Pj "P"
#Kj "K"
#Pk "P"
#Kk "K"
#top1 "K"
#top2 "K""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 33 (S-195): `m1_get_class_dummy_scope` — Zend's dummy scope, the called class after a rebind, a callable value and the magic receivers.
#[test]
fn the_thirty_third_review_get_class_dummy_scope_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class K {}
$k = new K;
t('a', fn() => Closure::bind(fn() => get_class(), $k)());
t('b', fn() => (function () { return get_class(); })->bindTo($k)());
t('c', fn() => Closure::bind(fn() => (static fn() => get_class())(), $k)());
t('d', fn() => Closure::bind(fn() => eval('return get_class();'), $k)());
t('e', fn() => (function () { return get_class(); })->bindTo(new stdClass)());
t('f', fn() => Closure::bind(function () { yield get_class(); }, $k)()->current());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#a [E8192:Calling get_class() without arguments is deprecated]"Closure"
#b [E8192:Calling get_class() without arguments is deprecated]"Closure"
#c [E8192:Calling get_class() without arguments is deprecated]"Closure"
#d [E8192:Calling get_class() without arguments is deprecated]"Closure"
#e [E8192:Calling get_class() without arguments is deprecated]"Closure"
#f [E8192:Calling get_class() without arguments is deprecated]"Closure""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 33 (S-195): `m2_called_class_after_unbind` — Zend's dummy scope, the called class after a rebind, a callable value and the magic receivers.
#[test]
fn the_thirty_third_review_called_class_after_unbind_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { static function mk() { return fn() => 1; } function imk() { return function () { return 1; }; } static function smk() { return static function () { return 1; }; } }
class K extends P {}
t('a', fn() => (new ReflectionFunction(K::mk()->bindTo(null)))->getClosureCalledClass()->name);
t('b', fn() => (new ReflectionFunction((new K)->imk()->bindTo(null)))->getClosureCalledClass()->name);
t('c', fn() => (new ReflectionFunction(K::smk()->bindTo(null, 'static')))->getClosureCalledClass()->name);
t('d', fn() => (new ReflectionFunction(Closure::bind(K::mk(), null)))->getClosureCalledClass()->name);
t('e', fn() => (new ReflectionFunction((new K)->imk()->bindTo(new P)->bindTo(null)))->getClosureCalledClass()->name);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#a "P"
#b "P"
#c "P"
#d "P"
#e "P""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 33 (S-195): `m3_value_fcc_private_trampoline` — Zend's dummy scope, the called class after a rebind, a callable value and the magic receivers.
#[test]
fn the_thirty_third_review_value_fcc_private_trampoline_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { private function pv() { return 'pv'; } function __call($n, $a) { return "call:$n"; } static function __callStatic($n, $a) { return "cs:$n"; } }
class K extends P { function a() { $v = ['P', 'pv']; return $v(...)(); } function b() { $v = 'K::pv'; return $v(...)(); } function c() { return ['P', 'pv'](...)(); } function d() { return 'P::pv'(...)(); } }
t('a', fn() => (new K)->a()); t('b', fn() => (new K)->b()); t('c', fn() => (new K)->c()); t('d', fn() => (new K)->d());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#a Error: Non-static method P::pv() cannot be called statically
#b Error: Non-static method P::pv() cannot be called statically
#c Error: Non-static method P::pv() cannot be called statically
#d "call:pv""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 33 (S-195): `m4_reflmethod_getclosure_private` — Zend's dummy scope, the called class after a rebind, a callable value and the magic receivers.
#[test]
fn the_thirty_third_review_reflmethod_getclosure_private_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { private function pv($a) { return "pv$a"; } function __call($n, $a) { return "call:$n"; } }
class Q { private function pv($a) { return "pv$a"; } }
class K extends P {}
t('a', fn() => (new ReflectionMethod('P', 'pv'))->getClosure(new K)(1));
t('b', fn() => (new ReflectionMethod('P', 'pv'))->getClosure(new P)(1));
t('c', fn() => (new ReflectionMethod('Q', 'pv'))->getClosure(new Q)(1));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#a "pv1"
#b "pv1"
#c "pv1""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 34 (S-195): `m1_getclosure_overridden_bind` — `ReflectionMethod::getClosure` wraps the declaring class's own method and checks `$object`.
#[test]
fn the_thirty_fourth_review_getclosure_overridden_bind_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { public function m() { return 'A.m/' . get_class($this); } }
class B extends A { public function m() { return 'B.m'; } }
$mk = fn() => (new ReflectionMethod('A', 'm'))->getClosure(new B);
t(1, function () use ($mk) { $g = $mk()->bindTo(new A); return $g ? $g() : 'refused'; });
t(2, function () use ($mk) { $g = $mk()->bindTo(new B, 'A'); return $g ? get_class($g) : 'refused'; });
t(3, fn() => $mk()->call(new A));
t(4, function () use ($mk) { $g = Closure::bind($mk(), new A, A::class); return $g ? $g() : 'refused'; });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 "A.m\/A"
#2 "Closure"
#3 "A.m\/A"
#4 "A.m\/A""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 34 (S-195): `m2_getclosure_static_bad_object` — `ReflectionMethod::getClosure` wraps the declaring class's own method and checks `$object`.
#[test]
fn the_thirty_fourth_review_getclosure_static_bad_object_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class P { private static function pvs() { return 'pvs'; } protected static function prs() { return 'prs'; } }
t(1, fn() => (new ReflectionMethod('P', 'pvs'))->getClosure('P')());
t(2, fn() => (new ReflectionMethod('P', 'prs'))->getClosure(5)());
t(3, fn() => (new ReflectionMethod('P', 'pvs'))->getClosure([])());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 TypeError: ReflectionMethod::getClosure(): Argument #1 ($object) must be of type ?object, string given
#2 TypeError: ReflectionMethod::getClosure(): Argument #1 ($object) must be of type ?object, int given
#3 TypeError: ReflectionMethod::getClosure(): Argument #1 ($object) must be of type ?object, array given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 34 (S-195): `m3_getclosure_internal_overridden_scope` — `ReflectionMethod::getClosure` wraps the declaring class's own method and checks `$object`.
#[test]
fn the_thirty_fourth_review_getclosure_internal_overridden_scope_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class MyAO extends ArrayObject { function count(): int { return 99; } }
$mk = fn() => (new ReflectionMethod('ArrayObject', 'count'))->getClosure(new MyAO([1]));
t(1, function () use ($mk) { $g = $mk()->bindTo(new MyAO([1, 2]), 'ArrayObject'); return $g ? get_class($g) : 'refused'; });
t(2, function () use ($mk) { $g = $mk()->bindTo(new MyAO([1, 2]), ArrayObject::class); return $g ? (new ReflectionFunction($g))->getClosureScopeClass()->name : 'refused'; });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 "Closure"
#2 "ArrayObject""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 35 (S-195): a bind refusal reaches a throwing handler inside the `try` around the bind; `getClosure` on a `\\Name`.
#[test]
fn the_thirty_fifth_review_bind_warning_at_once_and_backslash_name_stay_cured() {
    let script = r##"function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { function m() { return 'A.m'; } static function s() { return 'A.s'; } }
class B extends A { }
t(1, fn() => (new ReflectionMethod('\\A', 's'))->getClosure()());
t(2, fn() => (new ReflectionMethod('\\A', 'm'))->getClosure(new B)());
t(3, fn() => (new ReflectionMethod('\\B', 'm'))->getClosure(new stdClass));
set_error_handler(function ($n, $s) { throw new ErrorException($s, 0, $n); });
t(7, function () { $c = (new A)->m(...); try { $d = $c->bindTo(null); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
t(8, function () { try { $d = Closure::bind(fn() => 1, null, 'ArrayObject'); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
t(9, function () { $c = static fn() => 1; try { $d = $c->bindTo(new A); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
t(10, function () { $c = (new A)->m(...); try { $d = $c->bindTo(new B, 'B'); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
t(12, function () { $r = []; foreach ([new A, new B] as $o) { try { $r[] = Closure::bind($o->m(...), null, A::class) === null; } catch (ErrorException $e) { $r[] = 'c'; } } return $r; });
t(14, function () { $c = static function () { return 1; }; try { $d = $c->bindTo(new A); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 "A.s"
#2 "A.m"
#3 ReflectionException: Given object is not an instance of the class this method was declared in
#7 "caught-in-place"
#8 "caught-in-place"
#9 "caught-in-place"
#10 "caught-in-place"
#12 ["c","c"]
#14 "caught-in-place""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 36 (S-195): `m1_bind_warning_behind_pending_diag` — a bind refusal goes through the handler also behind a pending diagnostic.
#[test]
fn the_thirty_sixth_review_bind_warning_behind_pending_diag_stays_cured() {
    let script = r##"function t($l,$f){ echo "#$l "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
class A { function m(){ return 1; } }
set_error_handler(function($n,$s,$f,$l){ echo "[E$n:$s]"; return true; });
t(1, fn()=> [$u1, (new A)->m(...)->bindTo(null) === null]);
t(2, function(){ $a=[]; $x=$a['k']; $c=(new A)->m(...); $y=$c->bindTo(null); return $y===null; });
t(3, function(){ $x = "5 apples" + 1; return (fn()=>1)->bindTo(null, 'ArrayObject') === null; });
restore_error_handler();
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s); });
t(4, function(){ $c=(new A)->m(...); try { $r = @$u1 . 'x'; return $c->bindTo(null) === null; } catch (ErrorException $e) { return 'caught:'.$e->getMessage(); } });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [E2:Undefined variable $u1][E2:Cannot unbind $this of method, this will be an error in PHP 9][null,true]
#2 [E2:Undefined array key "k"][E2:Cannot unbind $this of method, this will be an error in PHP 9]true
#3 [E2:A non-numeric value encountered][E2:Cannot bind closure to scope of internal class ArrayObject, this will be an error in PHP 9]true
#4 "caught:Undefined variable $u1""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 37 (S-195): a pending diagnostic is delivered at the `try` boundary — outside the try that follows it, inside the one it arose in.
#[test]
fn the_thirty_seventh_review_pending_diagnostic_meets_a_try_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s) { throw new ErrorException(substr($s, 0, 22)); });
class A { function m() { return 1; } }
function w() { return "5 apples" + 1; }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo 'outside: ', $e->getMessage(), "\n"; } }
t(1, function () { $x = "5 apples" + 1; try { $r = (new A)->m(...)->bindTo(null); } catch (ErrorException $e) { return 'CAUGHT IN BIND TRY'; } return 'no'; });
t(2, function () { $x = w(); try { $r = (fn() => 1)->bindTo(null, 'ArrayObject'); } finally { echo '[finally ran]'; } return 'no'; });
t(3, function () { try { $x = w(); } catch (ErrorException $e) { echo '[origin]'; } try { return (new A)->m(...)->bindTo(null) === null; } catch (ErrorException $e) { return 'bind:' . $e->getMessage(); } });
t(4, function () { try { $x = [$u1, (new A)->m(...)->bindTo(null)]; } catch (ErrorException $e) { return ['c', $e->getMessage()]; } });
t(5, function () { $x = w(); try { echo '<in>'; } catch (ErrorException $e) { return 'caught in echo try'; } return 'r'; });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 outside: A non-numeric value en
#2 outside: A non-numeric value en
#3 [origin]"bind:Cannot unbind $this of"
#4 ["c","Undefined variable $u1"]
#5 outside: A non-numeric value en"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 38 (S-195): `o1_generator_catch_swallows_caller_diag` — what the caller left pending is delivered at the call site, not inside the callee's `try`.
#[test]
fn the_thirty_eighth_review_generator_catch_swallows_caller_diag_stays_cured() {
    let script = r##"function g() { try { $x = yield 1; } catch (Throwable $e) { yield 'GEN CAUGHT ' . $e->getMessage(); } yield 9; }
set_error_handler(function ($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
$g = g(); $g->current();
echo "#1 "; try { echo max($u, $g->send(1)), "\n"; } catch (ErrorException $e) { echo "caller got: ", $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 caller got: Undefined variable $u"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

/// Reviewer round 38 (S-195): what the caller left pending is reported at the call site (line and frame), and an undefined variable read in a callee keeps its own line.
#[test]
fn the_thirty_eighth_review_pending_diag_reported_at_the_call_site_stays_cured() {
    let script = r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s line $l]"; return true; });
function k() {
    try { $z = 1; } catch (Exception $e) { }
    return 2;
}
class TS { function __toString() { try { return 'ts'; } catch (Exception $e) { return 'x'; } } }
echo "#1 "; echo $u . k(), "\n";
echo "#2 "; echo max($u, k()), "\n";
echo "#3 "; echo $u . new TS, "\n";
function run($v, $stages) { foreach ($stages as $s) { try { $v = $s($v); } catch (DomainException $e) { $v = 'dom'; } } return $v; }
echo "#4 "; echo run(1, [fn($v) => $v + $undef1,
    fn($v) => $v . 'x']), "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [Undefined variable $u line 7]2
#2 [Undefined variable $u line 8]2
#3 [Undefined variable $u line 9]ts
#4 [Undefined variable $undef1 line 11]1x"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_thirty_ninth_review_callee_own_coercion_diag_delivered_in_the_callee_stays_cured() {
    let script = r##"function fe(int $x) { try { return $x + 1; } catch (Throwable $e) { return 'C'; } }
set_error_handler(function ($n, $s, $f, $l) { echo "[", substr($s, 0, 19), " L$l ", debug_backtrace()[1]['function'] ?? '-', "]"; return true; });
echo "#1 "; echo fe(1.5), "\n";
echo "#2 "; echo fe($u ?? 2.5), "\n";
set_error_handler(function ($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
echo "#3 "; try { echo fe(1.5), "\n"; } catch (ErrorException $e) { echo 'L', $e->getLine(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [Implicit conversion L1 fe]2
#2 [Implicit conversion L1 fe]3
#3 L1"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
#[test]
fn the_thirty_ninth_review_return_inside_a_try_delivers_before_leaving_stays_cured() {
    let script = r##"function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
function f2() { try { $x = w(); return 5; } finally { try { $y = un(); } catch (ErrorException $e) { return 'c2'; } } }
function f3() { try { $x = w(); return 5; } catch (ErrorException $e) { return 'c3'; } }
function f4() { try { return w(); } catch (ErrorException $e) { return 'c4'; } }
set_error_handler(function ($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
echo "#1 "; try { echo f2(), "\n"; } catch (ErrorException $e) { echo 'escaped: ', $e->getMessage(), "\n"; }
echo "#2 ", f3(), "\n";
echo "#3 ", f4(), "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 c2
#2 c3
#3 c4"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_thirty_ninth_review_deprecated_function_with_diagnostics_pending_stays_cured() {
    let script = r##"#[\Deprecated('old')] function od() { return 'od'; }
function w() { return "5 apples" + 1; }
set_error_handler(function ($n, $s, $f, $l) { echo "[H ", substr($s, 0, 20), "]"; return true; });
echo "#1 "; $a = [1]; $x = "$a" . od(); echo "\n";
echo "#2 "; $x = w() . od(); echo "\n";
echo "#3 "; $x = [$u, od(), $v]; echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [H Array to string conv][H Function od() is dep]
#2 [H A non-numeric value ][H Function od() is dep]
#3 [H Undefined variable $][H Function od() is dep][H Undefined variable $]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
#[test]
fn the_thirty_ninth_review_diagnostic_raised_by_the_handler_is_not_handled_stays_cured() {
    let script = r##"function w() { return "5 apples" + 1; } function un() { $a = []; return $a['nokey']; } $n = 0; set_error_handler(function ($no, $s, $f, $l) use (&$n) { $GLOBALS['log'][] = substr($s, 0, 12); if (!$n++) { $x = "9 q" + 1; } return true; }); echo "#1 "; $x = w(); $y = un(); echo json_encode($log), "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 
Warning: A non-numeric value encountered in Command line code on line 1
["A non-numeri","Undefined ar"]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_fortieth_review_an_undefined_argument_or_returned_variable_keeps_its_place_stays_cured() {
    let script = r##"function f(?int $a, int $b) { try { return $b; } catch (ErrorException $e) { return 'caught'; } }
#[\Deprecated('old')] function od($a) { return 'od'; }
function r() { try { return $u; } catch (ErrorException $e) { return 'c'; } }
function g() { try { $x = yield $u; } catch (ErrorException $e) { yield 'c'; } }
set_error_handler(function ($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
echo "#1 "; try { echo f($u, 1.5), "\n"; } catch (ErrorException $e) { echo substr($e->getMessage(), 0, 20), "\n"; }
echo "#2 "; try { echo od($u), "\n"; } catch (ErrorException $e) { echo substr($e->getMessage(), 0, 20), "\n"; }
echo "#3 "; try { echo r(), "\n"; } catch (ErrorException $e) { echo 'escaped ', substr($e->getMessage(), 0, 20), "\n"; }
echo "#4 "; try { echo g()->current(), "\n"; } catch (ErrorException $e) { echo 'escaped ', substr($e->getMessage(), 0, 20), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 Undefined variable $
#2 Undefined variable $
#3 escaped Undefined variable $
#4 escaped Undefined variable $"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_first_review_no_line_mark_outlives_its_diagnostic_stays_cured() {
    let script = r##"function tn(?int $a, int $b, $c = null) { try { return $b; } finally { } }
function tt(int $x) { try { return $x; } catch (LogicException $e) { return 'c'; } }
function k() { try { $z = 1; } catch (Exception $e) { } return 'ok'; }
$o = new stdClass;
echo "#1 "; try { @tn(null, 1.5, $o->np); } catch (TypeError $e) { } echo k(), "\n";
echo "#2 "; try { @tt($u); } catch (TypeError $e) { }
$a = 1;
echo $o->np, "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ok
#2 
Warning: Undefined property: stdClass::$np in Command line code on line 8"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_first_review_yield_of_a_plain_variable_is_read_in_the_generator_frame_stays_cured() {
    let script = r##"function g1() { try { yield $u; } finally { echo '[fi]'; } }
function g2() { try { yield $u => 1; } catch (ErrorException $e) { echo '[c-in-gen]'; } }
set_error_handler(function ($n, $s, $f, $l) { echo "[", substr($s, 0, 21), " L$l ", debug_backtrace()[1]['function'] ?? '-', "]"; return true; });
echo "#1 "; foreach (g1() as $k => $v) { echo json_encode([$k, $v]); } echo "\n";
set_error_handler(function ($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
foreach (['g1', 'g2'] as $i => $fn) {
    echo "#", $i + 2, " "; $g = $fn();
    try { $g->current(); echo 'no throw'; } catch (ErrorException $e) { echo 'escaped L', $e->getLine(); }
    echo ' valid=', json_encode($g->valid()), "\n";
}"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [Undefined variable $u L1 g1][0,null][fi]
#2 escaped L1 valid=false
#3 escaped L2 valid=false"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn an_exception_leaving_an_inner_foreach_frees_its_iterator() {
    let script = r##"function thr() { throw new LogicException('y'); }
function gt() { yield 1; throw new LogicException('x'); }
function a1() { $o = ''; foreach (['a', 'b'] as $x) { $o .= $x; try { foreach ([1, 2] as $v) { thr(); } } catch (LogicException $e) { $o .= 'X'; if (strlen($o) > 9) { return $o . '!LOOP'; } } } return $o; }
function a2() { $o = ''; foreach (['a', 'b'] as $x) { $o .= $x; try { foreach (gt() as $v) { $o .= $v; } } catch (LogicException $e) { $o .= 'X'; } finally { $o .= 'F'; } if (strlen($o) > 20) { return $o . '!LOOP'; } } return $o; }
function a3() { $o = ''; foreach ([1, 2] as $x) { try { foreach ([3, 4] as $y) { foreach ([5, 6] as $v) { throw new LogicException('z'); } } } catch (LogicException $e) { $o .= $x; } foreach ([7] as $w) { $o .= $w; } if (strlen($o) > 9) { return $o . '!LOOP'; } } return $o; }
echo a1(), ' ', a2(), ' ', a3(), "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"aXbX a1XFb1XF 1727"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_second_review_an_iterator_left_by_goto_does_not_cost_a_live_one_stays_cured() {
    let script = r##"// goto out of a foreach, then a caught exception in a later foreach of the same function
function thr() { throw new LogicException('y'); }
function f() { $o = '';
  foreach ([1, 2] as $a) { goto out; }
  out:
  foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } }
  return $o; }
echo "#1 ", f(), "\n";
// top level too
echo "#2 "; $o = ''; foreach (['a', 'b'] as $k => $a) { foreach ([3, 4] as $b) { goto done; } } done: foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } } echo $o, "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 7C9
#2 7C9"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_second_review_a_break_through_finally_does_not_cost_a_live_iterator_stays_cured() {
    let script = r##"// break/continue routed through a finally whose body loops over a try/finally, then a caught exception in a later foreach
function thr() { throw new LogicException('y'); }
function f() { $o = '';
  foreach ([1, 2] as $j) { try { break; } finally { foreach (['x'] as $r) { try { $o .= 'f'; } finally { $o .= 'g'; } } } }
  foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } }
  return $o; }
echo "#1 ", f(), "\n";
function g() { $o = '';
  for ($i = 0; $i < 2; $i++) { try { continue; } finally { foreach (['q'] as $r) { try { $o .= 'x'; } finally { $o .= 'y'; } } } }
  foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } }
  return $o; }
echo "#2 ", g(), "\n";
function h() { $o = '';
  switch (1) { case 1: try { break; } finally { foreach (['q'] as $r) { try { $o .= 'x'; } finally { $o .= 'y'; } } } }
  foreach ([7, 8, 9] as $v) { try { if ($v == 8) thr(); $o .= $v; } catch (LogicException $e) { $o .= 'C'; } }
  return $o; }
echo "#3 ", h(), "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 fg7C9
#2 xyxy7C9
#3 xy7C9"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_third_review_a_parked_jump_dies_with_the_finally_that_throws_stays_cured() {
    let script = r##"function t($n,$f){ echo "#$n "; try { echo $f(); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1,function(){ $o=''; try { foreach([1,2] as $v){ $o.='('; try { continue; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
t(2,function(){ $o=''; try { foreach([1,2] as $v){ $o.='('; try { continue; } finally { throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } try { $o.='t'; } finally { $o.='F'; } return $o; });
t(3,function(){ $o=''; try { foreach([1,2] as $v){ $o.='('; try { continue; } finally { if($v==1) throw new LogicException('x'); } } } catch(LogicException $e){ $o.='C'; } finally { $o.='F'; } return $o; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 (CF
#2 (CtF
#3 (CF"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_third_review_goto_frees_the_iterators_it_leaves_stays_cured() {
    let script = r##"function t($n,$f){ echo "#$n "; try { echo $f(); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1,function(){ $o=''; foreach([1,2] as $a){ goto out; } out: foreach([7,8,9] as $v){ try { foreach(['x','y'] as $b){ try { break; } finally { if($v==8) throw new LogicException('f'); } } $o.=$v; } catch(LogicException $e){ $o.='C'; } } return $o; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 7C9"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_third_review_goto_out_of_a_loop_from_a_catch_stays_cured() {
    let script = r##"class Stop extends Exception {}
function tick(){ static $c=0; global $T; if(++$T>300) throw new Stop('LOOP'); }
function t($n,$f){ global $T; $T=0; echo "#$n "; try { echo $f(); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class AG implements IteratorAggregate { function __construct(public $a){} function getIterator(): Iterator { return new ArrayIterator($this->a); } }
t(1,function(){ $o=''; $n=0;
foreach([1,2,3] as $v0){ tick(); $o.='('; foreach([1,2] as $v1){ tick(); $o.='('; try { foreach([7,8,9] as $v2){ tick(); $o.='('; if(++$n % 5 == 4) throw new LogicException('x');
if(++$n % 4 == 1) throw new LogicException('x');
 $o.=')'; }
if(++$n % 4 == 1) throw new LogicException('x');
if(++$n % 5 == 1) throw new LogicException('x');
} catch(LogicException $e){ $o.='C'; goto L1;
}
if(++$n % 5 == 3) throw new LogicException('x');
 $o.=')'; } L1: 
 $o.=')'; } L0: 
 return $o; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ((()()())(()(C)(((C)((()()(C)"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn a_return_inside_a_finally_discards_its_exception_and_runs_the_outer_finallys() {
    let script = r##"function a() { $o='';
  try { try { throw new LogicException('x'); } finally { $o.='F'; foreach ([1,2,3] as $v) { $o.='('; if ($v == 2) return $o.'R'; $o.=')'; } } } finally { $o.='G'; }
  return $o.'end'; }
function b() { $o='';
  try { try { throw new LogicException('x'); } finally { $o.='F'; return $o.'R'; } } finally { $o.='G'; }
  return $o.'end'; }
function c() { $o='';
  try { throw new LogicException('x'); } finally { $o.='F'; foreach ([1,2,3] as $v) { return $o.'R'; } }
  return $o.'end'; }
function d() { $o='';
  try { try { try { throw new LogicException('x'); } finally { $o.='F'; } } finally { $o.='G'; return $o.'R'; } } finally { $o.='H'; }
  return $o.'end'; }
function e() { $o='';
  try { try { return $o.'R1'; } finally { $o.='F'; throw new LogicException('x'); } } catch (LogicException $e) { $o.='C'; } finally { $o.='G'; }
  return $o.'end'; }
function f() { $o='';
  try { try { throw new LogicException('x'); } finally { $o.='F'; try { return $o.'R'; } finally { $o.='I'; } } } finally { $o.='G'; }
  return $o.'end'; }
foreach (['a','b','c','d','e','f'] as $f) { echo "#$f "; try { echo $f(); } catch (Throwable $e) { echo get_class($e); } echo "\n"; }
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#a F()(R
#b FR
#c FR
#d FGR
#e FCGend
#f FR"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_fourth_review_goto_destroys_the_inner_iterator_first_stays_cured() {
    let script = r##"class Stop extends Exception {}
$O=''; $T=0;
function e($s){ global $O; $O.=$s; }
function tick(){ global $T; if(++$T>250) throw new Stop('LOOP'); }
function t($n,$f){ global $T,$O; $T=0; $O=''; echo "#$n "; try { $r=$f(); echo $O,'|',$r; } catch(Throwable $e){ echo $O,'|',get_class($e),':',$e->getMessage(); } echo "\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class AG implements IteratorAggregate { function __construct(public $a){} function getIterator(): Iterator { return new ArrayIterator($this->a); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){} 
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }


t(1,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ goto L; } } L: return 'E'; });
t(2,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ goto L; } } } L: return 'E'; });
t(3,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ break 2; } } return 'E'; });
t(4,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ return 'R'; } } return 'E'; });
t(5,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { goto L; } finally { e('F'); } } } L: return 'E'; });
t(6,function(){ foreach(new DI([1,2],'1') as $a){ try { foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ goto L; } } } finally { e('F'); } } L: return 'E'; });
t(7,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { break 2; } finally { e('F'); } } } return 'E'; });
t(8,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { return 'R'; } finally { e('F'); } } } return 'E'; });
t(9,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ try { continue 2; } finally { e('F'); } } } return 'E'; });
t(10,function(){ foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ continue 2; } } return 'E'; });
t(11,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new LogicException; } } } catch(LogicException $e){ e('C'); } return 'E'; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ~2~1|E
#2 ~3~2~1|E
#3 ~2~1|E
#4 ~2~1|R
#5 F~2~1|E
#6 ~3~2F~1|E
#7 F~2~1|E
#8 F~2~1|R
#9 F~2F~2~1|E
#10 ~2~2~1|E
#11 ~1~2C|E"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_fourth_review_a_voided_return_does_not_take_the_exception_with_it_stays_cured() {
    let script = r##"class Stop extends Exception {}
$O=''; $T=0;
function e($s){ global $O; $O.=$s; }
function tick(){ global $T; if(++$T>250) throw new Stop('LOOP'); }
function t($n,$f){ global $T,$O; $T=0; $O=''; echo "#$n "; try { $r=$f(); echo $O,'|',$r; } catch(Throwable $e){ echo $O,'|',get_class($e),':',$e->getMessage(); } echo "\n"; }
function g($a){ foreach($a as $x){ yield $x; } }
class AG implements IteratorAggregate { function __construct(public $a){} function getIterator(): Iterator { return new ArrayIterator($this->a); } }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){} 
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }


t(1,function(){ try { throw new RuntimeException('x'); } finally { e('F');
  try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); }
  e('z'); }
  return 'E'; });
t(2,function(){ try { throw new RuntimeException('x'); } finally { e('F');
  foreach([1,2] as $v){ try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); } }
  e('z'); }
  return 'E'; });
t(3,function(){ try { try { throw new RuntimeException('x'); } finally { e('F');
  try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); }
  e('z'); } } catch(RuntimeException $e){ e('Q'); }
  return 'E'; });
t(4,function(){ try { throw new RuntimeException('x'); } finally { e('F');
  try { return 'R1'; } finally { e('f'); } }
  return 'E'; });
t(5,function(){ foreach([1,2] as $v){ try { throw new RuntimeException('x'); } finally { e('F');
  try { try { return 'R1'; } finally { e('f'); throw new LogicException('y'); } } catch(LogicException $e){ e('C'); }
  e('z'); } }
  return 'E'; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 FfCz|RuntimeException:x
#2 FfCfCz|RuntimeException:x
#3 FfCzQ|E
#4 Ff|R1
#5 FfCz|RuntimeException:x"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn iterators_released_by_an_exception_are_destroyed_before_the_handler_outer_first() {
    let script = r##"$O='';
function e($s){ global $O; $O.=$s; }
class DI implements Iterator { private $i=0; function __construct(private $a,private $t){}
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ e('~'.$this->t); } }
function t($n,$f){ global $O; $O=''; echo "#$n "; try { $r=$f(); echo $O,'|',$r; } catch(Throwable $e){ echo $O,'|',get_class($e); } echo "\n"; }
t(1,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } catch(RuntimeException $e){ e('C'); } return 'E'; });
t(2,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } catch(LogicException $e){ e('C'); } return 'E'; });
t(4,function(){ foreach(new DI([1,2],'1') as $a){ try { foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } catch(RuntimeException $e){ e('C'); } e('k'); break; } return 'E'; });
t(6,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } finally { e('F'); } return 'E'; });
t(7,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ throw new RuntimeException('x'); } } } } catch(RuntimeException $e){ e('C'); } return 'E'; });
t(8,function(){ try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ foreach(new DI([1,2],'3') as $c){ throw new RuntimeException('x'); } } } } catch(LogicException $e){ e('C'); } return 'E'; });
echo "#9 "; $O=''; try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } catch(RuntimeException $e){ e('C'); } echo $O, "\n";
echo "#10 "; $O=''; try { try { foreach(new DI([1,2],'1') as $a){ foreach(new DI([1,2],'2') as $b){ throw new RuntimeException('x'); } } } catch(LogicException $e){ e('C'); } } catch(RuntimeException $e){ e('D'); } echo $O, "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ~1~2C|E
#2 ~1~2|RuntimeException
#4 ~2Ck~1|E
#6 ~1~2F|RuntimeException
#7 ~1~2~3C|E
#8 ~1~2~3|RuntimeException
#9 ~1~2C
#10 ~1~2D"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_fifth_review_a_refused_bind_destroys_the_refused_object_at_once_stays_cured() {
    let script = r##"class D{ function __construct(public $t){} function __destruct(){ echo "~",$this->t; } }
function t($n,$f){ echo "#$n "; $r=$f(); echo '|',$r,"\n"; }
set_error_handler(function($n,$s){ echo "[W]"; return true; });
t(1,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('1')); return $r===null?'null':'cl'; });
t(2,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('2')); echo 'a'; return $r===null?'null':'cl'; });
t(3,function(){ $c=static function(){ return 1; }; $r=$c->bindTo(new D('3')); echo 'a'; echo 'b'; return 'x'; });
t(4,function(){ $c=static function(){ return 1; }; $r=[$c->bindTo(new D('4')), print('p')]; echo 'a'; return 'x'; });
function f5(){ $c=static function(){ return 1; }; $c->bindTo(new D('5')); }
t(5,function(){ f5(); echo 'a'; return 'x'; });
t(6,function(){ $c=static function(){ return 1; }; foreach([1,2] as $i){ $c->bindTo(new D('6'.$i)); echo 'i'; } return 'x'; });
echo "end\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [W]~1|null
#2 [W]~2a|null
#3 [W]~3ab|x
#4 [W]~4pa|x
#5 [W]~5a|x
#6 [W]~61i[W]~62i|x
end"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_fifth_review_the_faulting_statements_temporaries_are_destroyed_at_the_landing_stays_cured() {
    let script = r##"class D{ function __construct(public $t){} function __destruct(){ echo "~",$this->t; } function m($x=null){ return $this; } }
function thr(){ throw new LogicException('x'); }
function f1(){ try { foreach([1,2] as $b){ (new D('t'))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; }
function f2(){ try { foreach([1,2] as $b){ $x = [new D('t'), thr()]; } } catch(LogicException $x){ echo 'C'; } echo 'a'; }
function f3(){ foreach([1,2] as $o){ try { foreach([3] as $b){ (new D('t'.$o))->m(thr()); } } catch(LogicException $x){ echo 'C'; } echo 'a'; } }
echo "#1 "; f1(); echo "\n#2 "; f2(); echo "\n#3 "; f3(); echo "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ~tCa
#2 ~tCa
#3 ~t1Ca~t2Ca"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_sixth_review_a_landing_under_a_builtin_does_not_spend_the_notes_of_what_it_holds_stays_cured() {
    let script = r##"class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } }
function land(...$a){ try { foreach([1,2] as $i){ throw new LogicException('l'); } } catch(LogicException $e){ echo 'C'; } return $a[0]??null; }
echo "#1 "; array_map(fn($o)=>land(), [new D('t'), 5]); echo "a\n";
echo "#2 "; foreach([1,2] as $k){ array_map(fn($o)=>land(), [new D('t'.$k), 5]); echo 'i'; } echo "a\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 CC~ta
#2 CC~t1iCC~t2ia"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn an_exception_superseded_while_parked_for_a_finally_becomes_the_previous_of_the_new_one() {
    let script = r##"class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class XE extends LogicException { function __destruct(){ echo '^',$this->getMessage(); } }
function a(){ $r=new D('5'); try { throw new XE('11'); } finally { throw new RuntimeException('x'); } }
function b(){ $r=new D('5'); try { throw new XE('11'); } finally { try { throw new RuntimeException('x'); } catch(LogicException $e){} } }
function c(){ $r=new D('5'); try { throw new XE('11'); } finally { try { throw new XE('12'); } finally { throw new RuntimeException('x'); } } }
function d(){ try { throw new XE('11'); } finally { return 'R'; } }
foreach(['a','b','c'] as $f){ echo "$f "; try { $f(); } catch(Exception $e){ for($p=$e->getPrevious(); $p; $p=$p->getPrevious()) echo get_class($p),':',$p->getMessage(),' '; } unset($e,$p); echo "\n"; }
echo 'd ', d(), "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"a !5XE:11 ^11
b !5XE:11 ^11
c !5XE:12 XE:11 ^12^11
d ^11R"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_seventh_review_an_exception_discarded_by_return_in_finally_is_not_chained_stays_cured() {
    let script = r##"class XE extends LogicException {}
function ch($e){ $s=''; for($p=$e; $p; $p=$p->getPrevious()) $s.=get_class($p).':'.$p->getMessage().'>'; return $s; }
function a(){ try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); } }
function b(){ try { try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); } } catch(XE $q){ return ch($q); } }
function c(){ try { throw new XE('a'); } finally { try { return 1; } finally { throw new XE('b'); } } }
try { a(); } catch(XE $e){ echo ch($e), "\n"; }
echo b(), "\n";
try { c(); } catch(XE $e){ echo ch($e), "\n"; }
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"XE:b>
XE:b>
XE:b>XE:a>"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_eighth_review_a_superseded_return_value_dies_before_the_locals_stays_cured() {
    let script = r##"class D { function __construct(public $t){} function __destruct(){ echo '~',$this->t; } }
function s(){ $l=new D('L'); try { return new D('R'); } finally { return 'x'; } }
function u(){ $l=new D('L'); foreach([1] as $v){ try { return new D('R'); } finally { return 'y'; } } }
echo 's '; s(); echo "\nu "; u(); echo "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"s ~R~L
u ~R~L"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_a_hook_runs_only_for_an_access_the_scope_may_make_stays_cured() {
    let script = r##"class H3 { private string $z = 'z' { set { $this->z = $value . '!'; } get => $this->z; } public private(set) string $w = 'w' { set { $this->w = $value; } }
  function rd(){ return $this->z . $this->w; } function wr($v){ $this->z = $v; $this->w = $v; } }
$o = new H3;
foreach ([fn() => $o->z = 't', fn() => $o->z, fn() => $o->w = 't', function() use ($o) { $n = 'z'; $o->$n = 't'; }] as $f) { try { $f(); echo "ok\n"; } catch (Error $e) { echo $e->getMessage(), "\n"; } }
echo $o->rd(), "\n"; $o->wr('q'); echo $o->rd(), "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"Cannot access private property H3::$z
Cannot access private property H3::$z
Cannot modify private(set) property H3::$w from global scope
Cannot access private property H3::$z
zw
q!q"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_an_object_whose_constructor_failed_is_never_destructed_stays_cured() {
    let script = r##"class K { function __construct(public $x = 0, $t = 0) { if ($t) throw new Exception('c'); } function __destruct() { echo '[Kd', $this->x, ']'; } }
class L extends K { function __construct($t) { parent::__construct(7, $t); } }
function mk($t) { return new K(1, $t); }
function gg() { yield 1; new K(3, 1); }
try { new K(2, 1); } catch (Exception $e) { echo 'A '; } unset($e); echo '| ';
try { $k = mk(1); } catch (Exception $e) { echo 'B '; } unset($e); echo '| ';
try { new L(1); } catch (Exception $e) { echo 'C '; } unset($e); echo '| ';
try { new K(...['x' => 5, 'zz' => 1]); } catch (Error $e) { echo 'E '; } unset($e); echo '| ';
try { $o = new K(6); $o->__construct(6, 1); } catch (Exception $e) { echo 'F '; } unset($e, $o); echo '| ';
try { foreach (gg() as $v) {} } catch (Exception $e) { echo 'G '; } unset($e); echo '| ';
try { $c = 'K'; new $c(5, 1); } catch (Exception $e) { echo 'H '; } unset($e); echo "| end\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"A | B | C | E | F [Kd6]| G | H | end"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_a_cell_two_typed_properties_share_is_held_to_both_types_stays_cured() {
    let script = r##"class A { public float|string $fs = '5'; public string $s = 's'; function link() { $this->s = &$this->fs; return $this; } }
$a = (new A)->link();
try { $a->fs = 5.5; echo "ok\n"; } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
try { $a->s = 5; echo "ok\n"; } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
$a->fs = 'x'; var_dump($a->fs, $a->s);
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"Cannot assign float to reference held by property A::$fs of type string|float and property A::$s of type string, as this would result in an inconsistent type conversion
ok
string(1) "x"
string(1) "x""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_a_hooked_union_property_widens_like_a_plain_one_stays_cured() {
    let script = r##"declare(strict_types=1);
class P { public float|string $h = 'h' { set { $this->h = $value; } } public float|string $t = 't' { set(float|string $value) { $this->t = $value; } } public ?P $o = null; }
$o = new P; $o->h = 5; $o->t = 6; var_dump($o->h, $o->t);
$o->o = new P; $o->o->h = 7; var_dump($o->o->h);
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"float(5)
float(6)
float(7)"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_what_a_dead_frame_held_dies_before_the_handler_in_php_order_stays_cured() {
    let script = r##"class D { function __construct(public $t) {} function __destruct() { echo '~', $this->t; } }
function thr() { throw new LogicException('x'); }
function f(...$r) { $a = new D('a'); $b = new D('b'); thr(); }
function g() { $l = new D('l'); foreach ([new D('i')] as $v) { f(new D('v1'), new D('v2')); } }
try { g(); } catch (LogicException $e) { echo '|C'; } unset($e); echo "\n";
function h() { $x = new D('x'); try { thr(); } finally { echo '|F'; } }
try { h(); } catch (LogicException $e) { echo '|C'; } unset($e); echo "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"~a~b~l~i|C~v1~v2
|F~x|C"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_a_destructor_at_return_still_sees_the_later_locals_alive_stays_cured() {
    let script = r##"class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class DG extends D { function __destruct(){ echo '!',$this->t,'g',gc_collect_cycles(); } }
class DT extends D { function __destruct(){ echo '!',$this->t; throw new LogicException($this->t); } }
class M { function m($p){ $l=new DG('l'); $a=new D('a'); } }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); for($p=$e->getPrevious();$p;$p=$p->getPrevious()) echo '<',$p->getMessage(); } echo "|\n"; }
t(1,function(){ $l=new DG('l'); $a=new D('a'); });
t(2,function(){ (function(...$p){ $l=new DG('l'); })(new D('a')); });
t(3,function(){ (new M)->m(1); });
function ft($x){ $l=new DT('l'); $a=new D('a'); return $x; }
t(4,function(){ return ft(1); });
function ft2($x){ $l=new DT('l'); $a=new DT('a'); $b=new D('b'); return $x; }
t(5,function(){ return ft2(1); });
function fi(int $x): int { $l=new DG('l'); $a=new D('a'); return $x; }
t(6,function(){ return fi(1); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 !lg0!a=null|
#2 !lg0!a=null|
#3 !lg0!a=null|
#4 !l!a|LogicException:l|
#5 !l!a!b|LogicException:a<l|
#6 !lg0!a=1|"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_an_abandoned_generator_dies_with_its_finally_and_its_locals_stays_cured() {
    let script = r##"class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '~',$this->n; } }
function g8($t){ $l=new D('l'.$t); try { yield new D('y'.$t); yield 2; } finally { echo '[fin',$t,']'; } }
function in2() { $l = new D('i'); try { yield 1; yield 2; } finally { echo '(fi)'; } }
function out2() { $l = new D('o'); try { yield from in2(); } finally { echo '(fo)'; } }
function out4() { try { try { yield 1; } finally { echo '(f1)'; yield 9; echo '(f1b)'; } } finally { echo '(f2)'; } }
function f2(){ echo 'b1'; try { return new D('c2'); } finally { try { return 'd3'; } finally { echo 'F'; } } }
function t($n,$f){ echo "#$n "; try { $f(); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } echo "|\n"; }
t(1,function(){ foreach(g8(1) as $v){ break; } echo 'end'; });
t(2,function(){ $g=g8(2); $g->current(); unset($g); echo 'end'; });
t(3,function(){ g8(3)->current(); echo 'end'; });
t(4,function(){ $g=g8(4); $g->current(); echo 'mid'; $g->next(); echo 'end'; });
t(5,function(){ $o=new stdClass; $o->g=g8(5); $o->g->current(); $o=null; echo 'end'; });
t(6,function(){ $g = out2(); $g->current(); unset($g); echo 'G'; });
t(7,function(){ $g = out4(); $g->current(); unset($g); echo 'G'; });
t(8,function(){ $r = f2(); echo '|', $r; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [fin1]~l1end~y1|
#2 [fin2]~l2~y2end|
#3 [fin3]~l3~y3end|
#4 mid~y4end[fin4]~l4|
#5 [fin5]~l5~y5end|
#6 (fi)~i(fo)~oG|
#7 (f1)(f2)|Error:Cannot yield from finally in a force-closed generator|
#8 b1F~c2|d3|"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_the_tail_of_a_jump_past_a_finally_has_left_its_try_stays_cured() {
    let script = r##"class A { public $a = 1; function __construct(public $n='A'){} function __destruct() { echo "~{$this->n}"; } }
class T { public $a = 1; function __destruct() { throw new Exception('d'); } }
class H { private $prop { get { echo 'get '; return 42; } set { echo 'set '; } } function __get($n) { return $this->{$n}; } function __set($n, $v) { $this->{$n} = $v; } }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } echo "|\n"; }
t(1,function(){ foreach ([0] as $_) { try { foreach (new A as $v) { try { break 2; } finally { echo "f1"; } } } finally { echo "f2"; } } echo 'end'; });
t(2,function(){ foreach ([0] as $_) { try { foreach (new T as $v) { try { return 5; } finally { echo "f1"; } } } catch (Exception $e) { echo 'c2'; } finally { echo "f2"; } } echo 'end'; return 6; });
t(3,function(){ foreach ([0] as $_) { foreach (new T as $v) { try { break 2; } catch (Exception $e) { echo 'c1'; } finally { echo "f1"; } } } echo 'end'; });
t(4,function(){ try { foreach (new T as $v) { try { goto out; } catch (Exception $e) { echo 'c1'; } finally { echo "f1"; } } out: echo 'end'; } catch (Exception $e) { echo 'c0'; } });
t(5,function(){ $e = new Exception('Foo'); try { throw new Exception('Bar', 0, $e); } finally { throw new Exception('Dummy', 0, $e); } });
t(6,function(){ $h = new H; $h->prop; $h->prop = 1; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 f1~Af2end=null|
#2 f1c2f2end=6|
#3 f1|Exception:d|
#4 f1c0=null|
#5 |Exception:Dummy|
#6 get set =null|"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_a_discarded_return_value_dies_at_the_return_and_an_unwound_frame_dies_in_order_stays_cured() {
    let script = r##"class XE extends LogicException {}
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo '~',$this->n; } }
class W extends D { public $w; function __construct($n){ parent::__construct($n); $this->w=WeakReference::create($this); } }
function thr($m){ throw new XE($m); }
function mayb($b,...$a){ if($b) throw new XE('m'); return $a[0]??null; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '|',is_object($r)?'obj':var_export($r,true); } catch(Throwable $e){ echo '|T ',$e->getMessage(); } unset($e,$r); echo "|\n"; }
t(1,function(){ try { try { try { echo 'b1'; return new D('c2'); } finally { return 'd3'; } } finally { throw new XE('g6'); } } catch(XE $e0){ echo 'c[',$e0->getMessage(),']'; return new D('q16'); } });
t(2,function(){ try { echo 'b1'; try { $p=new D('c2'); try { return new D('d3'); } finally { return 'g6'; } } finally { $r=new D('p15'); echo 'q16'; } } catch(XE $e0){ echo 'c'; } });
t(3,function(){ try { try { return new D('a'); } finally { try { return new D('b'); } finally { echo 'F1'; } } } finally { echo 'F2'; } });
t(4,function(){ try { try { return new D('a'); } finally { try { echo 'i'; } finally { return 'b'; } } } finally { echo 'F2'; } });
t(5,function(){ $d1=new W('l'); str_repeat(new W('s'), mayb(1,1)); });
t(6,function(){ $b=1; $a=1; $a=new W('a'); $b=new W('b'); mayb(1,1); });
t(7,function(){ foreach([new W('i')] as $v) { $a=new W('a'); str_repeat(new W('s'), mayb(1,1)); } });
t(8,function(){ $a=new W('a'); foreach([new W('i'), new W('j')] as $v) { str_repeat(new W('s'), mayb(1,1)); } });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 b1~c2c[g6]|obj~q16|
#2 b1~d3q16~c2~p15|'g6'|
#3 F1~aF2|obj~b|
#4 i~aF2|'b'|
#5 ~s~l|T m|
#6 ~b~a|T m|
#7 ~s~i~a|T m|
#8 ~s~j~a~i|T m|"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_concat_converts_its_left_operand_after_the_right_one_is_evaluated_stays_cured() {
    let script = r##"class S { function __construct(public $t){} function __toString(){ echo 's',$this->t; return 'S'.$this->t; } function __destruct(){ echo '!',$this->t; } }
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
function f($x){ echo 'f'; return $x; }
function g(){ global $u; $u = 'changed'; return 'g'; }
function h(&$r){ $r = 'byref'; return 'h'; }
function thr(){ echo 't'; throw new Exception('m'); }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',is_object($r)?'obj':var_export($r,true); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } unset($e,$r); echo "|\n"; }
$u = 'orig';
t(1,function(){ global $u; return $u . g(); });
t(2,function(){ $v = 'a'; return $v . h($v); });
t(3,function(){ $v = 'a'; return $v . f('x') . h($v) . $v; });
t(4,function(){ $i = 1; return $i . ++$i; });
t(5,function(){ $v = 'a'; return "$v" . h($v); });
t(6,function(){ return new S('a') . f('x'); });
t(7,function(){ return new S('a') . thr(); });
t(8,function(){ return new D('a') . f('x'); });
t(9,function(){ return new S('a') . f('x') . new S('b'); });
t(10,function(){ $o = new S('o'); return $o->t . f('x') . $o; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ='changedg'|
#2 ='byrefh'|
#3 f='axhbyref'|
#4 ='22'|
#5 ='ah'|
#6 fsa!a='Sax'|
#7 t!a|Exception:m|
#8 f!a|Error:Object of class D could not be converted to string|
#9 fsa!asb!b='SaxSb'|
#10 fso!o='oxSo'|"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_a_jump_out_of_a_finally_block_is_refused_at_compile_time_stays_cured() {
    let refused = [
        r##"function a(){ foreach([1,2] as $v){ try { echo 1; } finally { continue; } } } echo 'x';"##,
        r##"while(1){ try { echo 1; } finally { try { break; } finally { echo 2; } } } echo 'x';"##,
        r##"function a(){ try { echo 1; } finally { goto out; } out: echo 2; } echo 'x';"##,
    ];
    let run = |script: &str| {
        let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
            .env_clear()
            .env("PATH", "/usr/bin:/bin")
            .arg("-r")
            .arg(script)
            .stdin(Stdio::null())
            .output()
            .expect("spawn phpr");
        String::from_utf8_lossy(&out.stdout).into_owned()
    };
    for script in refused {
        let got = run(script);
        assert!(got.contains("Fatal error: jump out of a finally block is disallowed in Command line code on line 1"), "{script}: {got}");
        assert!(!got.contains('x') || !got.ends_with('x'), "{script}: {got}");
    }
    assert_eq!(run(r##"function a(){ try { echo 1; } finally { foreach([1,2] as $v){ break; } a: echo 3; if (0) goto a; } } a(); echo 'x';"##), "13x");
}

#[test]
fn the_forty_ninth_matrix_a_warning_is_delivered_where_it_arises_before_the_side_effects_that_follow_stays_cured() {
    let script = r##"set_error_handler(function($no,$msg,$file,$line){ throw new ErrorException($msg, 0, $no, $file, $line); });
$log = [];
function side($s){ global $log; $log[] = $s; return $s; }
function t($n,$f){ global $log; $log=[]; echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(),'@',$e->getLine(),' tr=',count($e->getTrace()),':',$e->getTrace()[0]['function']??'-'; } echo ' log=',implode(',',$log),"|\n"; }
function a1(){ $a=[1];
  $x = "$a";
  side('after');
  return 1;
}
function a2(){ $a=[1];
  $x = "$a"; $y = side('s');
  return $y;
}
function a3(){
  $x = "5 apples" + 1;
  $GLOBALS['log'][] = 'g';
  return $x;
}
function a4(){ $a=[1];
  return side("$a");
}
function a5(){ $a=[1];
  $o = new stdClass;
  $o->p = "$a";
  $o->q = 2;
  return $o->q;
}
function a6(){ $a=[1];
  for ($i=0; $i<3; $i++) {
    $x = "$a";
    side("i$i");
  }
  return 1;
}
function a7(){ $a=[1];
  if ("$a" === 'Array') {
    side('then');
  }
  return 1;
}
function a8(){ $a = [];
  $v = $a['nokey'];
  side('after');
  return $v;
}
function a9(){
  $v = 1 + "3 x";
  try { side('in-try'); } catch (ErrorException $e) { side('caught-inner'); }
  return $v;
}
function a10(){ $a=[1];
  try { $x = "$a"; side('after'); } catch (ErrorException $e) { side('caught'); }
  return 1;
}
class C { function m(){ $a=[1]; $x = "$a"; side('m-after'); return 1; } }
t(1,'a1'); t(2,'a2'); t(3,'a3'); t(4,'a4'); t(5,'a5'); t(6,'a6'); t(7,'a7'); t(8,'a8'); t(9,'a9'); t(10,'a10');
t(11,function(){ return (new C)->m(); });
t(12,function(){ $a=[1]; $s = "$a"; side('closure-after'); return 1; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 |ErrorException:Array to string conversion@6 tr=3:{closure:Command line code:1} log=|
#2 |ErrorException:Array to string conversion@11 tr=3:{closure:Command line code:1} log=|
#3 |ErrorException:A non-numeric value encountered@15 tr=3:{closure:Command line code:1} log=|
#4 |ErrorException:Array to string conversion@20 tr=3:{closure:Command line code:1} log=|
#5 |ErrorException:Array to string conversion@24 tr=3:{closure:Command line code:1} log=|
#6 |ErrorException:Array to string conversion@30 tr=3:{closure:Command line code:1} log=|
#7 |ErrorException:Array to string conversion@36 tr=3:{closure:Command line code:1} log=|
#8 |ErrorException:Undefined array key "nokey"@42 tr=3:{closure:Command line code:1} log=|
#9 |ErrorException:A non-numeric value encountered@47 tr=3:{closure:Command line code:1} log=|
#10 =1 log=caught|
#11 |ErrorException:Array to string conversion@55 tr=4:{closure:Command line code:1} log=|
#12 |ErrorException:Array to string conversion@58 tr=3:{closure:Command line code:1} log=|"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_a_warning_inside_a_function_carries_its_own_line_stays_cured() {
    let script = r##"set_error_handler(function($no,$msg,$file,$line){ echo "[$line:$msg]"; return true; });
function k1(){
  return "5 apples" + 1;
}
function k2(){ $a=[1];
  return "$a";
}
function k3($u){
  return $u[5];
}
function k4(){
  return $undef;
}
function k5($o){
  return $o->nope;
}
function k6(){ $a=[1];
  return (string)$a;
}
function k7(){ $a=[1];
  $x = "$a"; return 1;
}
function k8(){
  return intdiv(1, 1) + "3 x";
}
function k9($a){
  return $a . "x";
}
function k10($a){
  if ($a == "1 x") {
    return 1 + "2 y";
  }
  return 0;
}
echo k1(), "\n";
echo k2(), "\n";
echo k3([1]), "\n";
echo k4(), "\n";
echo k5(new stdClass), "\n";
echo k6(), "\n";
echo k7(), "\n";
echo k8(), "\n";
echo k9([2]), "\n";
echo k10("1 x"), "\n";
$c = fn($a) => "$a";
echo $c([1]),
  "\n";
echo implode(',', array_map(function($a){
  return "$a";
}, [[1]])), "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"[3:A non-numeric value encountered]6
[6:Array to string conversion]Array
[9:Undefined array key 5]
[12:Undefined variable $undef]
[15:Undefined property: stdClass::$nope]
[18:Array to string conversion]Array
[21:Array to string conversion]1
[24:A non-numeric value encountered]4
[27:Array to string conversion]Arrayx
[31:A non-numeric value encountered]3
[45:Array to string conversion]Array
[49:Array to string conversion]Array"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_concat_assign_runs_to_string_and_throws_for_an_object_without_it_stays_cured() {
    let script = r##"class Foo { function __construct(public $v='bar'){} function __toString(){ echo '<ts>'; return $this->v; } }
class P { public $p = 'p'; public static $sp = 'sp'; public array $arr = ['x']; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } echo "|\n"; }
t(1,function(){ $s='a'; $s .= new Foo; return $s; });
t(2,function(){ $a=['a']; $a[0] .= new Foo; return $a; });
t(3,function(){ $o=new P; $o->p .= new Foo; return $o->p; });
t(4,function(){ P::$sp .= new Foo; return P::$sp; });
t(5,function(){ $s = new Foo('L'); $s .= 'x'; return $s; });
t(7,function(){ $o=new P; $o->arr[0] .= new Foo; return $o->arr; });
t(8,function(){ global $g; $g='g'; $g .= new Foo; return $g; });
t(9,function(){ $s='a'; $r=&$s; $r .= new Foo; return $s; });
t(10,function(){ $a=[new Foo('1'), new Foo('2')]; foreach($a as &$v){ $v .= '!'; } unset($v); return $a; });
t(11,function(){ $s='a'; $s .= new Foo('1') . new Foo('2'); return $s; });
t(12,function(){ $o=new P; $o->p .= $o->p . new Foo; return $o->p; });
t(13,function(){ $x = ['a'=>['b'=>'c']]; $x['a']['b'] .= new Foo; return $x; });
t(14,function(){ static $st = 's'; $st .= new Foo; return $st; });
t(15,function(){ $s = 5; $s .= new Foo; return $s; });
t(16,function(){ $s = null; $s .= new Foo; return $s; });
t(17,function(){ $f = new Foo('a'); return $f <=> 'a'; });
t(18,function(){ $f = new Foo('a'); return [$f == 'a', 'a' == $f, $f == new Foo('a'), $f . '' === 'a']; });
t(20,function(){ return str_replace('a', new Foo, 'aa') . strlen(new Foo) . implode(',', [new Foo, new Foo('z')]); });
t(105,function(){ $s='a'; $s .= new stdClass; return $s; });
t(106,function(){ $a=['a']; try { $a[0] .= new stdClass; } catch (Error $e) { echo 'E:',$e->getMessage(); } return $a; });
t(107,function(){ $o=new P; try { $o->p .= new stdClass; } catch (Error $e) { echo 'E'; } return $o->p; });
t(108,function(){ try { P::$sp .= new stdClass; } catch (Error $e) { echo 'E'; } return P::$sp; });
t(109,function(){ $a=[new stdClass]; try { foreach ($a as &$v) { $v .= '!'; } } catch (Error $e) { echo 'E'; } unset($v); return $a; });
t(110,function(){ $s = new stdClass; try { $s .= 'x'; } catch (Error $e) { echo 'E'; } return $s; });
t(111,function(){ $a=[[new stdClass]]; try { $a[0][0] .= 'x'; } catch (Error $e) { echo 'E'; } return $a; });
t(112,function(){ $s='a'; $f = function(){}; try { $s .= $f; } catch (Error $e) { echo 'E:',$e->getMessage(); } return $s; });
t(114,function(){ global $g; $g = 'g'; try { $g .= new stdClass; } catch (Error $e) { echo 'E'; } return $g; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 <ts>="abar"|
#2 <ts>=["abar"]|
#3 <ts>="pbar"|
#4 <ts>="spbar"|
#5 <ts>="Lx"|
#7 <ts>=["xbar"]|
#8 <ts>="gbar"|
#9 <ts>="abar"|
#10 <ts><ts>=["1!","2!"]|
#11 <ts><ts>="a12"|
#12 <ts>="ppbar"|
#13 <ts>={"a":{"b":"cbar"}}|
#14 <ts>="sbar"|
#15 <ts>="5bar"|
#16 <ts>="bar"|
#17 <ts>=0|
#18 <ts><ts><ts>=[true,true,true,true]|
#20 <ts><ts><ts><ts>="barbar3bar,z"|
#105 |Error:Object of class stdClass could not be converted to string|
#106 E:Object of class stdClass could not be converted to string=["a"]|
#107 E="p"|
#108 E="spbar"|
#109 E=[{}]|
#110 E={}|
#111 E=[[{}]]|
#112 E:Object of class Closure could not be converted to string="a"|
#114 E="g"|"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_a_diagnostic_of_a_compound_write_is_delivered_before_the_write_stays_cured() {
    let script = r##"function t($n,$f){ echo "#$n "; $f(); echo "|\n"; }
class C { public $p; }
class D { function h() { unset($this->a); } }
t(1,function(){ $m='a'; $q=[1]; set_error_handler(function($n,$s) use(&$m){ echo "[H:$s]"; $m = 100; }); $m .= $q; echo json_encode($m); });
t(2,function(){ $c=new C; unset($c->p); set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); $c->p++; echo json_encode($c->p); });
t(3,function(){ $c=new C; unset($c->p); set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; $c->p = 100; }); ++$c->p; echo json_encode($c->p); });
t(4,function(){ $c=new C; set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; unset($c->d); }); $c->d = 5; echo json_encode($c->d); });
t(5,function(){ $c=new C; set_error_handler(function($n,$s) use($c){ echo "[H:$s]"; unset($c->d); }); $c->d++; echo json_encode($c->d); });
t(6,function(){ $c=new D; set_error_handler([$c,'h']); $c->a += 5; echo json_encode($c->a); });
t(7,function(){ $c=new D; set_error_handler([$c,'h']); (++$c->a); echo json_encode($c->a); });
t(8,function(){ $c=new C; set_error_handler(function() use($c){ unset($c->p); }); unset($c->p); $v = ($c->p++); echo json_encode([$c->p, $v]); });
t(9,function(){ $c=new C; set_error_handler(function() use($c){ unset($c->p); }); unset($c->p); $v = (--$c->p); echo json_encode([$c->p, $v]); });"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 [H:Array to string conversion]"aArray"|
#2 [H:Undefined property: C::$p]101|
#3 [H:Undefined property: C::$p]101|
#4 [H:Creation of dynamic property C::$d is deprecated]5|
#5 [H:Creation of dynamic property C::$d is deprecated][H:Undefined property: C::$d]1|
#6 5|
#7 1|
#8 [1,null]|
#9 [null,null]|"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_loop_variables_of_a_killed_frame_die_in_zend_order_and_main_temporaries_keep_their_slots_stays_cured() {
    let script = r##"class DI implements Iterator { private $i=0; function __construct(private $a,private $t){} 
 function current(): mixed { return $this->a[$this->i]; } function key(): mixed { return $this->i; }
 function next(): void { $this->i++; } function rewind(): void { $this->i=0; } function valid(): bool { return $this->i<count($this->a); }
 function __destruct(){ echo '~'.$this->t; } }
function t($n,$f){ echo "#$n "; try { $f(); } catch(Throwable $e){ echo '|E'; } unset($e); echo "\n"; }
t(1, function(){ $n=0; L2: foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) goto L2; throw new Exception('x'); }  } });
t(2, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) break 2; throw new Exception('x'); }  } });
t(3, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) continue 2; throw new Exception('x'); }  } });
t(4, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) return 1; throw new Exception('x'); }  } });
t(5, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) break; throw new Exception('x'); }  } });
t(6, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) goto L9; throw new Exception('x'); }  }  L9: });
t(7, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){  throw new Exception('x'); } if($n) goto L8; }  L8: });
t(8, function(){ $n=0; L2: foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){  throw new Exception('x'); } if($n) goto L2; } });
t(9, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){  throw new Exception('x'); } if($n) break; } });
t(10, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){  throw new Exception('x'); } if($n) return 1; } });
t(11, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ foreach(new DI([1,2],'4') as $c){ if($n) break 3; throw new Exception('x'); } } } });
t(12, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ foreach(new DI([1,2],'4') as $c){ if($n) break 2; throw new Exception('x'); } } } });
t(13, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ if($n) break 2; foreach(new DI([1,2],'4') as $c){ throw new Exception('x'); } } } });
t(14, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ foreach(new DI([1,2],'4') as $c){ throw new Exception('x'); } if($n) break 2; } } });
t(15, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ throw new Exception('x'); if($n) break 2; } } });
t(16, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ switch(new DI([],'s')){ default: foreach(new DI([1,2],'3') as $b){ if($n) break 3; throw new Exception('x'); } } } });
t(17, function(){ $n=0; foreach(new DI([1,2],'2') as $a){ foreach(new DI([1,2],'3') as $b){ try { if($n) break 2; throw new Exception('x'); } finally { echo 'F'; } } } });
$n=0;
function gl(){ return $GLOBALS['argc'] > 0; }
switch(++$n % 3){ default: switch(++$n % 3){ case 2: switch(++$n % 3){ case 0: echo 'z'; } } }
switch(7){ default: switch(8){ default: var_dump(gl()); switch(9){ default: $GLOBALS['dyn1'] = 'd1'; $GLOBALS['dyn2'] = 'd2'; echo $GLOBALS['dyn1'], $dyn2, match(++$n){ 4 => 'four', default => 'other' }, "\n"; } case 99: echo "end\n"; } }
switch('a'){ case 'a': switch('b'){ case 'b': $GLOBALS['dyn3'] = 'd3'; case 'zz': echo "fall\n"; break; default: echo "WRONG\n"; } break; default: echo "WRONG2\n"; }
echo $dyn3, isset($GLOBALS['']) ? 'LEAK' : 'ok', "\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 ~3~2|E
#2 ~2~3|E
#3 ~2~3|E
#4 ~3~2|E
#5 ~2~3|E
#6 ~3~2|E
#7 ~2~3|E
#8 ~2~3|E
#9 ~2~3|E
#10 ~2~3|E
#11 ~2~4~3|E
#12 ~2~3~4|E
#13 ~2~3~4|E
#14 ~2~3~4|E
#15 ~2~3|E
#16 ~2~3~s|E
#17 F~2~3|E
zbool(true)
d1d2four
end
fall
d3ok"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
