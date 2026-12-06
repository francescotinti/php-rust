<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "$l: "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
trait T { function tg() { return get_class(); } static function tsg() { return get_class(); } function tc() { return cc(fn() => 1) . '|' . cc(static fn() => 1); } }
class P { use T;
    static function sm() { return 1; }
    function im() { return 1; }
    function g1() { return get_class(); }
    function g2() { return (fn() => get_class())(); }
    function g3() { return (static fn() => get_class())(); }
    function g4() { return (function () { return get_class(); })(); }
    function g5() { return (static function () { return get_class(); })(); }
    static function g6() { return get_class(); }
    static function g7() { return (fn() => get_class())(); }
    function g8() { return array_map(fn($x) => get_class(), [1])[0]; }
    function g9() { foreach ((function () { yield get_class(); })() as $v) return $v; }
    function g10() { return call_user_func('get_class'); }
    function g11() { return get_class($this) . '/' . get_parent_class() . '/' . get_called_class(); }
    function c1() { return cc(fn() => 1); }
    function c2() { return cc(static fn() => 1); }
    function c3() { return cc(function () {}); }
    function c4() { return cc(static function () {}); }
    function c5() { return cc($this->sm(...)); }
    function c6() { return cc($this->im(...)); }
    function c7() { return cc(self::sm(...)); }
    function c8() { return cc(static::sm(...)); }
    function c9() { return cc(P::sm(...)); }
    function c10() { return cc(Closure::fromCallable([$this, 'sm'])); }
    function c11() { return cc(Closure::fromCallable('P::sm')); }
    function c12() { return cc((fn() => 1)->bindTo(null, P::class)); }
    function c13() { return cc((fn() => 1)->bindTo(new K)); }
    function c14() { return cc(Closure::bind(static fn() => 1, null, K::class)); }
    function c15() { return cc((static fn() => fn() => 1)()); }
    function c16() { return cc((fn() => static fn() => 1)()); }
    static function c17() { return cc(fn() => 1) . '|' . cc(static fn() => 1) . '|' . cc(static::sm(...)); }
    function c18() { return cc('strlen'(...)) . '|' . cc(strlen(...)); }
    function c19() { return cc(P::im(...)); }
    function c20() { return cc(self::im(...)); }
}
class K extends P {}
class L extends K {}
foreach ([new P, new K, new L] as $o) {
    $c = get_class($o);
    foreach (get_class_methods($o) as $m) { t("$c.$m", fn() => $o->$m()); }
}
foreach (['P', 'K', 'L'] as $c) { t("$c::g6", fn() => $c::g6()); t("$c::g7", fn() => $c::g7()); t("$c::c17", fn() => $c::c17()); t("$c::tsg", fn() => $c::tsg()); }
t('top.g', fn() => get_class());
t('top.c', fn() => cc(fn() => 1) . '|' . cc(static fn() => 1) . '|' . cc(K::sm(...)) . '|' . cc((new L)->sm(...)) . '|' . cc([new L, 'im'](...)) . '|' . cc(Closure::bind(fn() => 1, new L, P::class)) . '|' . cc(Closure::bind(fn() => 1, null, K::class)));