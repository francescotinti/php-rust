<?php
namespace { set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class C { static function m() { return 'global C::m/' . static::class; } function i() { return 'global C::i/' . get_class($this); } private function pv() { return 'gpv'; } static function __callStatic($n, $a) { return "gcs:$n"; } }
class Imp { static function m() { return 'Imp::m'; } function i() { return 'Imp::i'; } }
class OnlyG { static function m() { return 'OnlyG::m'; } function i() { return 'OnlyG.i'; } }
}
namespace App { use Imp as C2; use Imp as OnlyG;
class C { static function m() { return 'App C::m/' . static::class; } function i() { return 'App C::i/' . get_class($this); }
  function a1() { return 'C::m'(...)(); } function a2() { return 'C::i'(...)(); } function a3() { return '\\C::m'(...)(); } function a4() { return 'App\\C::m'(...)(); } function a5() { return '\\App\\C::i'(...)(); } function a6() { return 'App\\C::i'(...)(); }
  function a7() { return 'C2::m'(...)(); } function a8() { return 'OnlyG::m'(...)(); } function a9() { return 'namespace\\C::m'(...)(); } function a10() { return 'C::pv'(...)(); } function a11() { return 'C::nope'(...)(); } function a12() { return \cc('C::m'(...)); }
  function a13() { return \cc('App\\C::i'(...)); } function a14() { return 'self::m'(...)(); } function a15() { return 'static::m'(...)(); } function a16() { return 'parent::m'(...)(); } function a17() { return 'SELF::i'(...)(); } function a18() { return 'c::M'(...)(); }
  function a19() { return 'C::m::x'(...)(); } function a20() { return '::m'(...)(); } function a21() { return 'C::'(...)(); } function a22() { return 'C::m'(); } function a23() { return 'OnlyG::m'(); } function a24() { return 'OnlyG::i'(...)(); }
  function a25() { return ' C::m'(...)(); } function a26() { return 'C ::m'(...)(); } function a27() { return "C::m"(...)(); } function a28() { $x = 'm'; return "C::$x"(...)(); } function a29() { return 'Nope::m'(...)(); } function a30() { return 'App\\Nope::m'(...)(); }
  function a31() { return 'strlen'(...)('abc'); } function a32() { return 'App\\f'(...)(); } function a33() { return 'f'(...)(); } function a34() { return \cc('static::m'(...)); } function a35() { return 'OnlyG::nope'(...)(); } function a36() { return 'C::M'(...)(); }
}
class K extends C { static function m() { return 'App K::m'; } }
function f() { return 'App f'; }
$i = 0;
foreach (['C', 'K'] as $cn) for ($n = 1; $n <= 36; $n++) \t(++$i . "[$cn.a$n]", fn() => (new ("App\\$cn"))->{"a$n"}());
\t(++$i . '[top C::m]', fn() => 'C::m'(...)());
\t(++$i . '[top C::i]', fn() => 'C::i'(...)());
\t(++$i . '[top App C::m]', fn() => 'App\\C::m'(...)());
\t(++$i . '[top OnlyG]', fn() => 'OnlyG::m'(...)());
\t(++$i . '[top C2]', fn() => 'C2::m'(...)());
\t(++$i . '[top f]', fn() => 'f'(...)());
\t(++$i . '[top cc]', fn() => \cc('C::m'(...)));
\t(++$i . '[top nope]', fn() => 'C::nope'(...)());
}
