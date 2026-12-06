<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

trait T { function tg() { return get_class(); } static function tsg() { return get_class(); } function tcl() { return (fn() => get_class())(); } function tgen() { foreach ((function () { yield get_class(); })() as $v) return $v; } }
interface I { const C = 1; }
class P implements I { use T;
    public $h { get => get_class(); }
    function __get($n) { return get_class(); }
    function __call($n, $a) { return get_class(); }
    static function __callStatic($n, $a) { return get_class(); }
    function __toString() { return get_class(); }
    function __invoke() { return get_class(); }
    function ev() { return eval('return get_class();'); }
    function us() { $a = [2, 1]; $r = ''; usort($a, function ($x, $y) use (&$r) { $r = get_class(); return $x <=> $y; }); return $r; }
    function cufa() { return call_user_func_array('get_class', []); }
    function fcc() { $f = get_class(...); return $f(); }
    function fcs() { $f = 'get_class'(...); return $f(); }
    function sv() { $f = 'get_class'; return $f(); }
    function am() { return array_map('get_class', [$this]); }
    function nul() { return get_class(null); }
    function named() { return get_class(object: $this); }
    function nest() { return (fn() => (static fn() => (function () { return get_class(); })())())(); }
    function gen() { yield get_class(); }
    static function sgen() { yield get_class(); }
    function par() { return get_parent_class(); }
    function cal() { return get_called_class(); }
    static function scal() { return get_called_class(); }
    static function spar() { return get_parent_class(); }
    function cl() { return function () { return get_class(); }; }
    function scl() { return static function () { return get_class(); }; }
    function arr() { return fn() => get_class(); }
    function sarr() { return static fn() => get_class(); }
    function rf() { return (new ReflectionFunction('get_class'))->invoke(); }
    function anon() { return strlen(get_class(new class { })) > 5; }
    function anon2() { $o = new class { function g() { return str_contains(get_class(), "class@anonymous"); } }; return $o->g(); }
    function anon3() { $o = new class extends P { function g2() { return get_parent_class() . '/' . (get_class() === static::class ? 'same' : 'diff'); } }; return $o->g2(); }
}
class K extends P { function kpar() { return get_parent_class(); } static function kspar() { return get_parent_class(); } function kg() { return get_class(); } }
class U { function ug() { return get_class(); } }
enum E { case A; function g() { return get_class(); } static function sg() { return get_class(); } const F = 3; }
$k = new K; $p = new P; $u = new U;
t(1, fn() => $k->tg()); t(2, fn() => K::tsg()); t(3, fn() => $k->tcl()); t(4, fn() => $k->tgen());
t(5, fn() => $k->h); t(6, fn() => $k->nope); t(7, fn() => $k->nopem()); t(8, fn() => K::nopes()); t(9, fn() => (string)$k); t(10, fn() => $k());
t(11, fn() => $k->ev()); t(12, fn() => $k->us()); t(13, fn() => $k->cufa()); t(14, fn() => $k->fcc()); t(15, fn() => $k->fcs()); t(16, fn() => $k->sv());
t(17, fn() => $k->am()); t(18, fn() => $k->nul()); t(19, fn() => $k->named()); t(20, fn() => $k->nest());
t(21, fn() => iterator_to_array($k->gen())); t(22, fn() => iterator_to_array(K::sgen()));
t(23, fn() => $k->par()); t(24, fn() => $k->cal()); t(25, fn() => K::scal()); t(26, fn() => K::spar()); t(27, fn() => $k->kpar()); t(28, fn() => K::kspar()); t(29, fn() => $p->par()); t(30, fn() => P::spar());
t(31, fn() => ($k->cl())()); t(32, fn() => ($k->scl())()); t(33, fn() => ($k->arr())()); t(34, fn() => ($k->sarr())());
t(35, fn() => Closure::bind($k->cl(), $u, U::class)()); t(36, fn() => Closure::bind($k->cl(), null, U::class)()); t(37, fn() => $k->cl()->bindTo($u)()); t(38, fn() => $k->cl()->call($u));
t(39, fn() => Closure::bind($k->scl(), null, U::class)()); t(40, fn() => Closure::bind($k->arr(), $u, U::class)()); t(41, fn() => Closure::bind($k->sarr(), null, K::class)());
t(42, fn() => Closure::bind(function () { return get_class(); }, $k, K::class)()); t(43, fn() => Closure::bind(function () { return get_class(); }, null, K::class)()); t(44, fn() => Closure::bind(fn() => get_class(), $k)());
t(45, fn() => (function () { return get_class(); })->call($k)); t(46, fn() => Closure::bind(function () { return get_parent_class(); }, null, K::class)()); t(47, fn() => Closure::bind(function () { return get_called_class(); }, null, K::class)());
t(48, fn() => Closure::bind(function () { return get_called_class(); }, $k, P::class)()); t(49, fn() => $k->rf()); t(50, fn() => $k->anon()); t(51, fn() => $k->anon2()); t(52, fn() => $k->anon3());
t(53, fn() => E::A->g()); t(54, fn() => E::sg()); t(55, fn() => $k->kg()); t(56, fn() => Closure::bind($k->cl(), $k, 'static')());
t(57, fn() => get_class()); t(58, fn() => get_parent_class()); t(59, fn() => get_called_class()); t(60, fn() => call_user_func('get_class')); t(61, fn() => array_map(fn($f) => $f(), ['get_class']));
t(62, fn() => (function () { return get_class(); })()); t(63, fn() => get_class(...)()); t(64, fn() => Closure::bind(fn() => get_class(...)(), null, K::class)());
t(65, fn() => Closure::bind(fn() => call_user_func('get_class'), null, K::class)()); t(66, fn() => Closure::bind(fn() => array_map('get_called_class', [1]), null, K::class)());
class DD { function __destruct() { echo "[d:", get_class(), "]"; } } class DK extends DD {}
t(67, function () { $x = new DK; unset($x); return 1; });
t(68, fn() => get_class(new K, 1)); t(69, fn() => get_class("K")); t(70, fn() => get_class(object: null)); t(71, fn() => get_parent_class($k)); t(72, fn() => get_parent_class('K')); t(73, fn() => get_parent_class('nope')); t(74, fn() => get_parent_class($p));
