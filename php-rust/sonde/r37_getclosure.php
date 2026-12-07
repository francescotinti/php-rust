<?php
$GLOBALS['n']=0;
function t($f){ $n=++$GLOBALS['n']; echo "#$n "; try{ echo json_encode($f()),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
interface I { static function is(); function im(); }
abstract class P implements I { private function pv($a = 1){ return 'P.pv' . $a; } protected function pr(){ return static::class; } static function st(){ return static::class; } function im(){ return 'P.im'; } static function is(){ return 'P.is'; } abstract function ab(); function &rf(){ static $v = 1; return $v; } function gen(){ yield static::class; } function vr(int $a, &$b, ...$r){ $b = $a; return count($r); } }
trait T { function tm(){ return self::class . '/' . static::class; } static function ts(){ return static::class; } private function tp(){ return 'tp'; } }
class Q extends P { use T { tm as protected al; tp as public pub; } function ab(){ return 'Q.ab'; } private function pv($a = 2){ return 'Q.pv' . $a; } function __invoke($x){ return "inv$x"; } function __toString(){ return 'Qs'; } }
class R extends Q {}
enum E: int { case A = 1; function lbl(){ return $this->name; } static function mk(){ return self::A; } }
$q = new Q; $r = new R;
t(fn() => (new ReflectionMethod('P', 'pv'))->getClosure($q)());
t(fn() => (new ReflectionMethod('Q', 'pv'))->getClosure($r)(7));
t(fn() => (new ReflectionMethod('P', 'pv'))->getClosure($r)(...['a' => 5]));
t(fn() => (new ReflectionClass('R'))->getMethod('pr')->getClosure($r)());
t(fn() => (new ReflectionClass('R'))->getMethod('st')->getClosure()());
t(fn() => (new ReflectionClass($r))->getMethod('st')->getClosure(null)());
t(fn() => (new ReflectionObject($r))->getMethod('al')->getClosure($r)());
t(fn() => (new ReflectionObject($q))->getMethod('pub')->getClosure($q)());
t(fn() => (new ReflectionMethod('Q', 'ts'))->getClosure()());
t(fn() => ReflectionMethod::createFromMethodName('R::tm')->getClosure($r)());
t(fn() => (new ReflectionMethod('\\Q', '__invoke'))->getClosure($q)(3));
t(fn() => (new ReflectionMethod('q', '__TOSTRING'))->getClosure($r)());
t(fn() => (new ReflectionMethod('Q', 'ab'))->getClosure($r)());
t(fn() => (new ReflectionMethod('P', 'im'))->getClosure($q)());
t(fn() => iterator_to_array((new ReflectionMethod('P', 'gen'))->getClosure($r)()));
t(function () use ($q) { $c = (new ReflectionMethod('P', 'vr'))->getClosure($q); $b = 0; $n = $c(4, $b, 1, 2); return [$n, $b]; });
t(function () use ($q) { $c = (new ReflectionMethod('P', 'vr'))->getClosure($q); $b = 0; $n = $c(...[4, &$b, 9]); return [$n]; });
t(function () use ($q) { $c = (new ReflectionMethod('P', 'rf'))->getClosure($q); $x = &$c(); $x++; return $c(); });
t(fn() => (new ReflectionMethod('E', 'lbl'))->getClosure(E::A)());
t(fn() => (new ReflectionMethod(E::A, 'mk'))->getClosure()()->name);
t(fn() => (new ReflectionEnum('E'))->getMethod('lbl')->getClosure(E::A)());
t(fn() => (new ReflectionMethod('P', 'pv'))->getClosure(new stdClass)());
t(fn() => (new ReflectionMethod('P', 'pv'))->getClosure()());
t(fn() => (new ReflectionMethod('P', 'pv'))->getClosure(5)());
t(fn() => array_map((new ReflectionMethod('Q', 'pv'))->getClosure($q), [1, 2]));
t(fn() => call_user_func_array((new ReflectionMethod('Q', 'pv'))->getClosure($q), ['a' => 9]));
t(function () use ($q) { $m = new ReflectionMethod('Q', 'pv'); $m->setAccessible(true); return [$m->invoke($q, 3), $m->invokeArgs($q, [4]), $m->getClosure($q)(5)]; });
t(function () use ($r) { $c = (new ReflectionMethod('P', 'pr'))->getClosure($r); $f = new ReflectionFunction($c); return [$f->getName(), $f->getClosureScopeClass()->name, get_class($f->getClosureThis()), $f->getClosureCalledClass()->name, $f->isStatic()]; });
t(function () { $c = (new ReflectionMethod('R', 'st'))->getClosure(); $f = new ReflectionFunction($c); return [$f->getName(), $f->getClosureScopeClass()->name, $f->getClosureThis(), $f->getClosureCalledClass()->name, $f->isStatic()]; });
t(function () use ($q, $r) { $c = (new ReflectionMethod('P', 'pr'))->getClosure($q); return @$c->bindTo($r)(); });
t(function () use ($q) { $c = (new ReflectionMethod('P', 'pr'))->getClosure($q); return @$c->bindTo(new stdClass) === null; });
t(function () use ($q) { $c = (new ReflectionMethod('P', 'pr'))->getClosure($q); return @$c->bindTo($q, 'Q') === null; });
t(fn() => (new ReflectionFunction('strlen'))->getClosure()('abc'));
t(fn() => (new ReflectionFunction(fn($x) => $x * 2))->getClosure()(4));
t(fn() => (new ReflectionMethod('ArrayObject', 'count'))->getClosure(new ArrayObject([1, 2]))());
t(fn() => (new ReflectionMethod('Exception', 'getMessage'))->getClosure(new RuntimeException('hi'))());
t(fn() => (new ReflectionClass('Q'))->getConstructor());
t(fn() => array_map(fn($m) => $m->name, array_filter((new ReflectionClass('R'))->getMethods(), fn($m) => $m->isStatic())));
