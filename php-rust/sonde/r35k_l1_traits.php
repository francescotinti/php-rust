<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

trait T { public function tm() { return 'tm/' . self::class . '/' . static::class . '/' . __CLASS__ . '/' . __FUNCTION__ . '/' . __METHOD__; } private function tp() { return 'tp/' . self::class . '/' . static::class; }
  public static function ts() { return 'ts/' . self::class . '/' . static::class; } protected function tq() { return 'tq/' . get_class($this); } abstract function need(); static $cnt = 0; function inc() { return ++static::$cnt; } }
class U { use T { tm as protected am; tp as public pubp; ts as private static2; } function need() { return 'U.need'; } function viaAlias() { return $this->am(); } }
class V extends U { function need() { return 'V.need'; } public function tm() { return 'V.tm'; } }
class W { use T { T::tm insteadof T2; T2::tm as tm2; } use T2; function need() { return 'W.need'; } }
trait T2 { public function tm() { return 't2m/' . self::class; } function own2() { return 'own2/' . static::class; } }
abstract class AB { abstract function ab(); static function sab() { return 'sab/' . static::class; } function conc() { return 'conc/' . static::class . '/' . $this->ab(); } abstract static function asb(); }
class AC extends AB { function ab() { return 'AC.ab'; } static function asb() { return 'AC.asb/' . static::class; } }
interface I { function im(); static function is(); const K = 3; }
class IC implements I { function im() { return 'IC.im'; } static function is() { return 'IC.is/' . static::class; } }
$i = 0;
$objs = ['u' => new U, 'v' => new V, 'w' => new W];
foreach (['U', 'V', 'W', 'T', 'T2'] as $cn) foreach (['tm', 'am', 'pubp', 'tp', 'ts', 'static2', 'tq', 'fm', 'tm2', 'own2', 'need', 'inc', 'viaAlias'] as $mn) {
  t(++$i . "[RM($cn,$mn) info]", function () use ($cn, $mn) { $m = new ReflectionMethod($cn, $mn); return [$m->class, $m->name, $m->isPublic(), $m->isProtected(), $m->isPrivate(), $m->isStatic(), $m->isFinal(), $m->isAbstract()]; });
  foreach ($objs as $on => $o) t(++$i . "[RM($cn,$mn)->getClosure($on)]", function () use ($cn, $mn, $o) { $c = (new ReflectionMethod($cn, $mn))->getClosure($o); return [cc($c), $c()]; });
  t(++$i . "[RM($cn,$mn)->getClosure()]", function () use ($cn, $mn) { $c = (new ReflectionMethod($cn, $mn))->getClosure(); return [cc($c), $c()]; });
  t(++$i . "[RM($cn,$mn)->invoke(u)]", function () use ($cn, $mn, $objs) { $m = new ReflectionMethod($cn, $mn); return $m->invoke($m->isStatic() ? null : $objs['u']); });
}
$ac = new AC; $ic = new IC;
foreach ([['AB', 'sab'], ['AC', 'sab'], ['AB', 'asb'], ['AC', 'asb'], ['AB', 'conc'], ['AC', 'conc'], ['AC', 'ab'], ['I', 'is'], ['IC', 'is'], ['IC', 'im']] as [$cn, $mn]) {
  t(++$i . "[RM($cn,$mn)->getClosure(ac)]", function () use ($cn, $mn, $ac) { $c = (new ReflectionMethod($cn, $mn))->getClosure($ac); return [cc($c), $c()]; });
  t(++$i . "[RM($cn,$mn)->getClosure(ic)]", function () use ($cn, $mn, $ic) { $c = (new ReflectionMethod($cn, $mn))->getClosure($ic); return [cc($c), $c()]; });
  t(++$i . "[RM($cn,$mn)->getClosure()]", function () use ($cn, $mn) { $c = (new ReflectionMethod($cn, $mn))->getClosure(); return [cc($c), $c()]; });
  t(++$i . "[RM($cn,$mn)->getClosure(null)->bindTo]", function () use ($cn, $mn, $ac) { $c = (new ReflectionMethod($cn, $mn))->getClosure($ac); $d = $c->bindTo(new AC); return [cc($d), $d ? $d() : null]; });
}
t(++$i . '[alias closure call later]', function () use ($objs) { $c = (new ReflectionMethod('U', 'am'))->getClosure($objs['v']); return [$c(), $c->call(new U), $c->bindTo(new V)()]; });
t(++$i . '[static trait counter]', function () { $c = (new ReflectionMethod('U', 'inc'))->getClosure(new V); return [$c(), $c(), U::$cnt, V::$cnt]; });
