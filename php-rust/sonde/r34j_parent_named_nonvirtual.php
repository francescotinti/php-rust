<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class A { public function m() { return 'A.m/' . get_class($this); } protected function o() { return 'A.o'; } private function p() { return 'A.p'; } public static function s() { return 'A.s/' . static::class; }
  function fromA($o) { return [$o->m(...)(), $o->p(...)(), $o->o(...)()]; } function ccA($o) { return [cc($o->m(...)), cc($o->p(...)), cc($o->o(...))]; } }
class B extends A { public function m() { return 'B.m'; } protected function o() { return 'B.o'; } private function p() { return 'B.p'; } public static function s() { return 'B.s'; }
  function t1() { return A::m(...)(); } function t2() { return cc(A::m(...)); } function t3() { $g = A::m(...)->bindTo(new A); return $g ? $g() : 'refused'; } function t4() { return cc(A::m(...)->bindTo(new B, 'A')); } function t5() { return A::m(...)->call(new A); }
  function t6() { return A::o(...)(); } function t7() { return cc(A::o(...)); } function t8() { return A::s(...)(); } function t9() { return cc(A::s(...)); }
  function t10() { return Closure::fromCallable('A::m')(); } function t11() { return Closure::fromCallable(['A', 'm'])(); } function t12() { return Closure::fromCallable([$this, 'A::m'])(); } function t13() { return Closure::fromCallable('parent::m')(); } function t14() { return Closure::fromCallable([$this, 'parent::m'])(); }
  function t15() { return cc(Closure::fromCallable(['A', 'm'])); } function t16() { $g = Closure::fromCallable(['A', 'm'])->bindTo(new A); return $g ? $g() : 'refused'; } function t17() { return cc(Closure::fromCallable([$this, 'parent::m'])); } function t18() { return call_user_func('A::m'); } function t19() { return call_user_func([$this, 'parent::m']); } function t20() { return call_user_func('parent::m'); }
  function t21() { return A::m(); } function t22() { return parent::m(); } function t23() { $v = ['A', 'm']; return $v(); } function t24() { $v = 'A::m'; return $v(); } function t25() { return 'A::m'(...)(); } function t26() { return cc('A::m'(...)); } function t27() { $g = 'A::m'(...)->bindTo(new A); return $g ? $g() : 'refused'; }
  function t28() { return array_map('A::m', [1]); } function t29() { return array_map(['A', 'm'], [1]); } function t30() { return array_map(A::m(...), [1]); } function t31() { return (new ReflectionMethod('A', 'm'))->invoke($this); } function t32() { return (new ReflectionMethod('A::m'))->getClosure($this)(); }
  function t33() { return (new ReflectionFunction(A::m(...)))->getName() . '/' . (new ReflectionFunction(A::o(...)))->getName(); } function t34() { return A::m(...) == A::m(...); } function t35() { return is_callable('A::m') && is_callable(['A', 'o']) && is_callable('parent::o'); }
  function t36() { return [A::o(...)->bindTo(new B) ? 1 : 0, A::o(...)->bindTo(new B, 'A') ? 1 : 0, A::o(...)->bindTo(new B, 'B') ? 1 : 0]; } function t37() { return [A::m(...)->bindTo(new C) ? 1 : 0, A::m(...)->bindTo(new C, 'A') ? 1 : 0, A::m(...)->bindTo(new C)()]; } }
class C extends B { public function m() { return 'C.m'; } }
$i = 0;
foreach (['B', 'C'] as $cn) for ($n = 1; $n <= 37; $n++) t(++$i . "[$cn.t$n]", fn() => (new $cn)->{"t$n"}());
t(++$i, fn() => (new A)->fromA(new B));
t(++$i, fn() => (new A)->ccA(new B));
t(++$i, fn() => (new B)->fromA(new C));
t(++$i, fn() => (new B)->ccA(new C));
