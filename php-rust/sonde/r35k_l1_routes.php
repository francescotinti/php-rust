<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class A { public function m() { return 'A.m/' . static::class . '/' . get_class($this); } protected function o() { return 'A.o/' . static::class; } private function p() { return 'A.p/' . static::class; }
  public static function s() { return 'A.s/' . static::class; } private static function ps() { return 'A.ps/' . static::class; } function __construct(public $v = 1) {} function onlyA() { return 'onlyA/' . static::class . '/' . $this->v; } }
class B extends A { public function m() { return 'B.m/' . static::class; } protected function o() { return 'B.o/' . static::class; } private function p() { return 'B.p/' . static::class; } public static function s() { return 'B.s/' . static::class; } function __construct($v = 2) { $this->v = $v * 10; } }
class C extends B { }
enum E: int { case X = 1; case Y = 2; function lab() { return 'lab/' . $this->name . '/' . static::class; } static function mk() { return 'mk/' . static::class; } const Z = self::X; }
$i = 0;
$objs = ['a' => new A, 'b' => new B, 'c' => new C];
foreach (['A', 'B', 'C', 'a', '\\A', '\\b'] as $cn) foreach (['m', 'o', 'p', 's', 'ps', 'onlyA', 'M', 'ONLYA'] as $mn) {
  t(++$i . "[RC($cn)->getMethod($mn) decl]", fn() => (new ReflectionClass($cn))->getMethod($mn)->class . '::' . (new ReflectionClass($cn))->getMethod($mn)->name);
  foreach ($objs as $on => $o) {
    t(++$i . "[RC($cn)->getMethod($mn)->getClosure($on)()]", function () use ($cn, $mn, $o) { $c = (new ReflectionClass($cn))->getMethod($mn)->getClosure($o); return [cc($c), $c()]; });
  }
  t(++$i . "[RC($cn)->getMethod($mn)->getClosure()]", function () use ($cn, $mn) { $c = (new ReflectionClass($cn))->getMethod($mn)->getClosure(); return [cc($c), $c()]; });
}
foreach ($objs as $on => $o) foreach (['m', 'o', 'p', 's', 'onlyA'] as $mn) {
  t(++$i . "[RO($on)->getMethod($mn)->getClosure(same)]", function () use ($mn, $o) { $c = (new ReflectionObject($o))->getMethod($mn)->getClosure($o); return [cc($c), $c()]; });
  t(++$i . "[RM(obj $on,$mn)->getClosure(same)]", function () use ($mn, $o) { $c = (new ReflectionMethod($o, $mn))->getClosure($o); return [cc($c), $c()]; });
  t(++$i . "[createFromMethodName($on::$mn)]", function () use ($mn, $o) { $c = ReflectionMethod::createFromMethodName(get_class($o) . '::' . $mn)->getClosure($o); return [cc($c), $c()]; });
  t(++$i . "[getMethods filter $on $mn]", function () use ($mn, $o) { foreach ((new ReflectionClass($o))->getMethods() as $m) if ($m->name === $mn) { $c = $m->getClosure($o); return [$m->class, cc($c), $c()]; } return 'none'; });
}
foreach ($objs as $on => $o) {
  t(++$i . "[getConstructor $on]", function () use ($o) { $m = (new ReflectionClass($o))->getConstructor(); $c = $m->getClosure($o); $r = $c(7); return [$m->class, cc($c), $r, $o->v]; });
  t(++$i . "[A ctor closure on $on]", function () use ($o) { $c = (new ReflectionMethod('A', '__construct'))->getClosure($o); $c(5); return [cc($c), $o->v]; });
}
t(++$i . '[RE lab X]', function () { $c = (new ReflectionEnum('E'))->getMethod('lab')->getClosure(E::X); return [cc($c), $c()]; });
t(++$i . '[RE lab Y via RM]', function () { $c = (new ReflectionMethod(E::Y, 'lab'))->getClosure(E::Y); return [cc($c), $c()]; });
t(++$i . '[RE mk]', function () { $c = (new ReflectionEnum(E::class))->getMethod('mk')->getClosure(); return [cc($c), $c()]; });
t(++$i . '[RE cases]', function () { $c = (new ReflectionEnum('E'))->getMethod('cases')->getClosure(); return [cc($c), count($c())]; });
t(++$i . '[RE from]', function () { $c = (new ReflectionMethod('E', 'from'))->getClosure(); return [cc($c), $c(2)->name]; });
t(++$i . '[RE tryFrom null obj]', function () { $c = (new ReflectionMethod('E', 'tryFrom'))->getClosure(null); return [$c(9), $c(1)->name]; });
t(++$i . '[RE lab wrong obj]', fn() => (new ReflectionMethod('E', 'lab'))->getClosure(new A)());
t(++$i . '[RE lab null]', fn() => (new ReflectionMethod('E', 'lab'))->getClosure()());
t(++$i . '[RE lab bind other case]', function () { $c = (new ReflectionMethod('E', 'lab'))->getClosure(E::X); return $c->bindTo(E::Y)(); });
