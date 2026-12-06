<?php
function t($l, $f) { echo "$l: "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { function m() { return 'A.m/' . static::class; } static function s() { return 'A.s/' . static::class; } private static function pvs() { return 'pvs'; } private function pv() { return 'A.pv'; } }
class B extends A { function m() { return 'B.m'; } static function s() { return 'B.s'; } }
class X {}
foreach ([['A','m'],['A','s'],['A','pvs'],['A','pv'],['B','m'],['B','s']] as [$c,$m]) foreach (['null' => null, 'A' => new A, 'B' => new B, 'X' => new X, 'str' => 'A', 'int' => 5, 'arr' => []] as $on => $o) t("$c::$m($on)", fn() => (new ReflectionMethod($c, $m))->getClosure($o)());
t('noarg inst', fn() => (new ReflectionMethod('A', 'm'))->getClosure()());
t('noarg static', fn() => (new ReflectionMethod('B', 's'))->getClosure()());

set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '/' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()) . '/' . $r->getNumberOfParameters(); }
interface I { function im($a); } abstract class Ab implements I { abstract protected function ab($x); function im($a) { return 'Ab.im' . $a . static::class; } protected function pt($a = 1) { return 'Ab.pt' . static::class; } }
trait T { private function tp() { return 'T.tp/' . self::class . '/' . static::class; } static function ts() { return 'T.ts/' . static::class; } }
class C1 extends Ab { use T; protected function ab($x) { return 'C1.ab'; } protected function pt($a = 1) { return 'C1.pt'; } function __call($n, $a) { return "call:$n"; } static function __callStatic($n, $a) { return "cs:$n"; } function __invoke($q) { return "inv$q"; } }
class C2 extends C1 { function im($a) { return 'C2.im'; } }
class MyAO extends ArrayObject { function count(): int { return 99; } }
enum E: string { case A = 'a'; function label() { return 'L' . $this->value; } static function mk() { return 'mk' . static::class; } }
$objs = ['C1' => new C1, 'C2' => new C2];
foreach ([['Ab','im'],['Ab','pt'],['Ab','ab'],['C1','ab'],['C1','pt'],['C1','tp'],['C1','ts'],['C1','im'],['C2','im'],['C2','pt'],['C1','__invoke'],['C1','__call'],['C2','tp'],['I','im']] as [$c, $m]) foreach ($objs as $on => $o) {
  t("$c::$m on $on", fn() => (new ReflectionMethod($c, $m))->getClosure($o)(1));
  t("$c::$m on $on cc", fn() => cc((new ReflectionMethod($c, $m))->getClosure($o)));
  foreach (['C1' => [new C1], 'C2' => [new C2], 'null' => [null], 'C2,C1' => [new C2, 'C1'], 'C1,Ab' => [new C1, 'Ab'], 'C1,static' => [new C1, 'static']] as $bn => $b) t("$c::$m on $on bindTo($bn)", function () use ($c, $m, $o, $b) { $g = (new ReflectionMethod($c, $m))->getClosure($o)->bindTo(...$b); return $g ? [$g(2), cc($g)] : 'refused'; });
  t("$c::$m on $on call(C2)", fn() => (new ReflectionMethod($c, $m))->getClosure($o)->call(new C2, 3));
}
t('nope', fn() => (new ReflectionMethod('C1', 'nope'))->getClosure(new C1)(1));
t('ao count', fn() => (new ReflectionMethod('ArrayObject', 'count'))->getClosure(new MyAO([1, 2]))());
t('myao count', fn() => (new ReflectionMethod('MyAO', 'count'))->getClosure(new MyAO([1, 2]))());
t('ao count rebind', fn() => (new ReflectionMethod('ArrayObject', 'count'))->getClosure(new MyAO([1]))->bindTo(new ArrayObject([1, 2, 3]), 'ArrayObject')());
t('exc msg', fn() => (new ReflectionMethod('Exception', 'getMessage'))->getClosure(new RuntimeException('boom'))());
t('enum label', fn() => (new ReflectionMethod('E', 'label'))->getClosure(E::A)());
t('enum mk', fn() => (new ReflectionMethod('E', 'mk'))->getClosure()());
t('enum cc', fn() => cc((new ReflectionMethod(E::class, 'label'))->getClosure(E::A)));
t('str ctor', fn() => (new ReflectionMethod('C1::im'))->getClosure(new C2)(1));
t('obj ctor', fn() => (new ReflectionMethod(new C2, 'im'))->getClosure(new C2)(1));
t('invoke', fn() => (new ReflectionMethod('Ab', 'pt'))->invoke(new C1));
