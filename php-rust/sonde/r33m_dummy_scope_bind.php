<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "$l: "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class P { private $pp = 'pp'; protected $qq = 'qq'; private function pv() { return 'pv'; } protected function pt() { return 'pt'; } static function mk() { return fn() => static::class; } function imk() { return function () { return static::class . '/' . self::class; }; } static function smk() { return static function () { return static::class; }; }
  private static function spv() { return 'spv'; } function __call($n, $a) { return "call:$n"; } static function __callStatic($n, $a) { return "cs:$n"; } }
class K extends P {
  function va() { $v = ['P', 'pv']; return $v(...)(); } function vb() { $v = 'K::pv'; return $v(...)(); } function vc() { return ['P', 'pv'](...)(); } function vd() { return 'P::pv'(...)(); }
  function ve() { $v = ['P', 'nope']; return $v(...)(); } function vf() { return 'P::nope'(...)(); } function vg() { $v = 'P::nope'; return $v(...)(); } function vh() { $v = [$this, 'nope']; return $v(...)(); }
  static function vs() { $v = ['P', 'nope']; return $v(...)(); } function vi() { $v = ['P', 'pt']; return $v(...)(); } function vj() { return 'P::pt'(...)(); } function vk() { $v = ['P', 'mk']; return cc($v(...)); } }
class Q { private function pv($a) { return "pv$a"; } private static function sp($a) { return "sp$a"; } protected function pt($a) { return "pt$a"; } function pub($a) { return "pub$a"; } }
class U { private $x = 'ux'; }
$tops = ['fn' => fn() => 1, 'sfn' => static fn() => 1, 'fun' => function () { return 1; }, 'mk' => K::mk(), 'imk' => (new K)->imk(), 'smk' => K::smk(), 'Pmk' => P::mk()];
$binds = ['null' => [null], 'U' => [new U], 'K' => [new K], 'null,P' => [null, 'P'], 'null,K' => [null, K::class], 'null,static' => [null, 'static'], 'U,static' => [new U, 'static'], 'U,U' => [new U, 'U'], 'K,P' => [new K, P::class], 'null,null' => [null, null],
  'null,stdClass' => [null, 'stdClass'], 'U,Closure' => [new U, 'Closure'], 'null,ArrayObject' => [null, 'ArrayObject'], 'U,obj' => [new U, new K], 'null,Exception' => [null, new Exception('x')]];
foreach ($tops as $tn => $f) { echo "$tn: ", cc($f), "\n";
  foreach ($binds as $bn => $b) { t("$tn.bindTo($bn)", fn() => cc($f->bindTo(...$b))); t("$tn.bind($bn).bindTo(null)", function () use ($f, $b) { $g = $f->bindTo(...$b); return $g ? cc($g->bindTo(null)) : 'refused'; }); } }
foreach (['get_class()', 'self::class', 'static::class', 'get_called_class()', 'isset($this)?1:0', '$this->x ?? "nox"', '(static fn() => get_class())()', '(fn() => static::class)()', '(function () { return self::class; })()', 'cc(fn() => 1)', 'cc(static fn() => 1)'] as $body) {
  $f = eval("return function () { return $body; };");
  foreach (['U' => [new U], 'U,U' => [new U, 'U'], 'null,U' => [null, 'U'], 'U>null' => [new U]] as $bn => $b) { t("[$body] $bn", function () use ($f, $b, $bn) { $g = $f->bindTo(...$b); if ($bn === 'U>null') $g = $g->bindTo(null); return $g(); }); }
  t("[$body] call(U)", fn() => $f->call(new U)); t("[$body] plain", fn() => $f()); }
foreach (['va','vb','vc','vd','ve','vf','vg','vh','vi','vj','vk'] as $m) t("K.$m", fn() => (new K)->$m());
t('K::vs', fn() => K::vs());
foreach ([['P','pv',new K],['P','pv',new P],['Q','pv',new Q],['Q','sp',null],['Q','pt',new Q],['Q','pub',new Q],['P','pt',new K],['P','spv',null]] as [$c, $m, $o]) { t("getClosure $c::$m", fn() => (new ReflectionMethod($c, $m))->getClosure($o)(1)); t("getClosure $c::$m cc", fn() => cc((new ReflectionMethod($c, $m))->getClosure($o))); }