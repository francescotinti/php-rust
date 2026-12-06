<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class G { private function gpv() { return 'gpv'; } function __call($n, $a) { return "Gcall:$n"; } }
class P extends G { private function pv() { return 'pv'; } protected function pt() { return 'pt'; } function pu() { return 'pu/' . static::class; } static function st() { return 'st/' . static::class; } private static function spv() { return 'spv'; }
  function a1() { $v = ['P', 'pv']; return $v(...)(); } function a2() { $v = 'P::pv'; return $v(...)(); } function a3() { return ['P', 'pv'](...)(); } function a4() { return 'P::pv'(...)(); }
  function a5() { $v = [self::class, 'nope']; return $v(...)(); } function a6() { $v = [static::class, 'nope']; return $v(...)(); } function a7() { $v = ['G', 'gpv']; return $v(...)(); } function a8() { $v = ['G', 'nope']; return $v(...)(); }
  function a9() { $v = ['K', 'kpv']; return $v(...)(); } function a10() { $v = ['K', 'nope']; return $v(...)(); } function a11() { $v = 'p::PV'; return $v(...)(); } function a12() { $v = ['\\P', 'nope']; return $v(...)(); }
  function a13() { $v = ['P', 'pu']; return $v(...)(); } function a14() { $v = ['P', 'st']; return $v(...)(); } function a15() { $v = ['P', 'spv']; return $v(...)(); } function a16() { $v = 'P::pt'; return $v(...)(); }
  function a17() { $f = function () { $v = ['P', 'nope']; return $v(...)(); }; return $f(); } function a18() { $f = static function () { $v = ['P', 'nope']; return $v(...)(); }; return $f(); } function a19() { $f = fn() => ['P', 'nope'](...)(); return $f(); } function a20() { $f = static fn() => 'P::nope'(...)(); return $f(); }
  function a21() { $v = ['P', 'nope']; return cc($v(...)); } function a22() { return cc('P::nope'(...)); } function a23() { $v = ['P', 'nope']; return is_callable($v) ? call_user_func($v) : 'nc'; } function a24() { $v = 'P::nope'; return array_map($v, [1]); }
  function a25() { $v = ['P', 'nope']; return Closure::fromCallable($v)(); } function a26() { return Closure::fromCallable('P::nope')(); } function a27() { $v = ['P', 'nope']; return $v(); } function a28() { $v = 'P::nope'; return $v(); }
  function a29() { $v = ['P', 'pv']; return $v(); } function a30() { $v = 'P::pv'; return $v(); } function a31() { return 'P::pv'(); } function a32() { return ['P', 'pv'](); }
  function a33() { foreach ((function () { $v = ['P', 'nope']; yield $v(...)(); })() as $x) return $x; } function a34() { return eval('$v = ["P", "nope"]; return $v(...)();'); } function a35() { $v = ['parent', 'gpv']; return $v(...)(); } function a36() { $v = ['self', 'nope']; return $v(...)(); } function a37() { $v = ['static', 'nope']; return $v(...)(); }
  static function s1() { $v = ['P', 'nope']; return $v(...)(); } static function s2() { return 'P::nope'(...)(); } static function s3() { $v = ['P', 'pv']; return $v(...)(); } static function s4() { return 'P::pv'(...)(); } static function s5() { $v = 'P::pu'; return $v(...)(); }
}
class K extends P { private function kpv() { return 'kpv'; } function __call($n, $a) { return "Kcall:$n"; } static function __callStatic($n, $a) { return "Kcs:$n"; } }
class NoCall { private function pv() { return 'pv'; } function a1() { $v = ['NoCall', 'pv']; return $v(...)(); } function a2() { $v = ['NoCall', 'nope']; return $v(...)(); } function a3() { return 'NoCall::nope'(...)(); } function a4() { return 'NoCall::pv'(...)(); } function a5() { $v = 'NoCall::a1'; return $v(...)(); } function a6() { return 'NoCall::a1'(...)(); } }
class OnlyCS { static function __callStatic($n, $a) { return "cs:$n"; } function a1() { $v = ['OnlyCS', 'nope']; return $v(...)(); } function a2() { return 'OnlyCS::nope'(...)(); } function a3() { $v = 'OnlyCS::nope'; return cc($v(...)); } }
$i = 0;
foreach (['P' => fn() => new P, 'K' => fn() => new K] as $cn => $mk) for ($n = 1; $n <= 37; $n++) t(++$i . "[$cn.a$n]", fn() => $mk()->{"a$n"}());
foreach (['P', 'K'] as $cn) for ($n = 1; $n <= 5; $n++) { t(++$i . "[$cn::s$n]", fn() => $cn::{"s$n"}()); t(++$i . "[$cn->s$n]", fn() => (new $cn)->{"s$n"}()); }
for ($n = 1; $n <= 6; $n++) t(++$i . "[NoCall.a$n]", fn() => (new NoCall)->{"a$n"}());
for ($n = 1; $n <= 3; $n++) t(++$i . "[OnlyCS.a$n]", fn() => (new OnlyCS)->{"a$n"}());
t(++$i . '[top arr]', function () { $v = ['P', 'nope']; return $v(...)(); });
t(++$i . '[top str]', fn() => 'P::nope'(...)());
t(++$i . '[top K str]', fn() => 'K::nope'(...)());
t(++$i . '[top K arr]', function () { $v = ['K', 'kpv']; return $v(...)(); });
t(++$i . '[bound K]', fn() => Closure::bind(function () { $v = ['P', 'nope']; return $v(...)(); }, new K, K::class)());
t(++$i . '[bound K noscope]', fn() => Closure::bind(function () { $v = ['P', 'nope']; return $v(...)(); }, new K)());
t(++$i . '[bound K lit]', fn() => Closure::bind(function () { return 'P::nope'(...)(); }, new K, K::class)());
t(++$i . '[bound K lit noscope]', fn() => Closure::bind(function () { return 'P::pu'(...)(); }, new K)());
t(++$i . '[bound K lit pv noscope]', fn() => Closure::bind(function () { return 'P::pv'(...)(); }, new K)());
