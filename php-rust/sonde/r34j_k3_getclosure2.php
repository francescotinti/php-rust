<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class P { private $v = 'pv'; private function pv($a = 1) { return "P.pv$a/" . $this->v . '/' . static::class; } protected function pt() { return 'P.pt'; } public function pu() { return 'P.pu/' . get_class($this) . '/' . static::class . '/' . self::class; } static function st() { return 'P.st/' . static::class; } private static function spv() { return 'P.spv/' . static::class; } function ask($c, $m, $o) { return (new ReflectionMethod($c, $m))->getClosure($o)(); } }
class K extends P { private $v = 'kv'; private function pv($a = 1) { return "K.pv$a/" . $this->v; } function pu() { return 'K.pu'; } }
class MyAO extends ArrayObject { function count(): int { return 99; } private function hid() { return 'hid'; } }
enum En: string { case A = 'a'; case B = 'b'; function lab() { return 'lab' . $this->value; } static function sm() { return 'En.sm/' . static::class; } private function epv() { return 'epv' . $this->name; } }
$k = new K; $p = new P; $i = 0;
foreach ([['P','pv'],['P','pt'],['P','pu'],['P','st'],['P','spv'],['K','pv'],['K','pu'],['K','pt'],['K','st']] as [$c, $m]) {
  $rm = new ReflectionMethod($c, $m);
  foreach (['k' => $k, 'p' => $p] as $on => $o) {
    t(++$i . "[$c::$m($on) bindTo(K)]", function () use ($rm, $o) { $f = $rm->getClosure($o); return cc($f->bindTo(new K)); });
    t(++$i . "[$c::$m($on) bindTo(P)()]", function () use ($rm, $o) { $f = $rm->getClosure($o)->bindTo(new P); return $f ? $f() : 'refused'; });
    t(++$i . "[$c::$m($on) bindTo(null)]", function () use ($rm, $o) { $f = $rm->getClosure($o); return cc($f->bindTo(null)); });
    t(++$i . "[$c::$m($on) bindTo(k,K)]", function () use ($rm, $o) { $f = $rm->getClosure($o); return cc($f->bindTo(new K, 'K')); });
    t(++$i . "[$c::$m($on) bindTo(k,P)]", function () use ($rm, $o) { $f = $rm->getClosure($o); return cc($f->bindTo(new K, 'P')); });
    t(++$i . "[$c::$m($on) call(K)]", function () use ($rm, $o) { return $rm->getClosure($o)->call(new K); });
    t(++$i . "[$c::$m($on) named]", function () use ($rm, $o) { $f = $rm->getClosure($o); return call_user_func_array($f, ['a' => 7]); });
    t(++$i . "[$c::$m($on) cufa]", function () use ($rm, $o) { return call_user_func_array($rm->getClosure($o), [3]); });
    t(++$i . "[$c::$m($on) map]", function () use ($rm, $o) { return array_map($rm->getClosure($o), [4]); });
    t(++$i . "[$c::$m($on) fcc]", function () use ($rm, $o) { return cc(Closure::fromCallable($rm->getClosure($o))) . '|' . cc($rm->getClosure($o)(...)); });
    t(++$i . "[$c::$m($on) same]", function () use ($rm, $o) { return [$rm->getClosure($o) == $rm->getClosure($o), (new ReflectionFunction($rm->getClosure($o)))->getName()]; });
  }
  t(++$i . "[$c::$m from P scope k]", fn() => $k->ask($c, $m, $k));
  t(++$i . "[$c::$m from P scope p]", fn() => $p->ask($c, $m, $p));
  t(++$i . "[$c::$m wrong type]", fn() => $rm->getClosure(new stdClass)());
  t(++$i . "[$c::$m str]", fn() => $rm->getClosure('K'));
  t(++$i . "[$c::$m invoke]", fn() => $rm->invoke($rm->isStatic() ? null : $k));
}
$in = [['ArrayObject','count',fn() => new ArrayObject([1,2,3])],['ArrayObject','count',fn() => new MyAO([1])],['MyAO','count',fn() => new MyAO([1])],['MyAO','hid',fn() => new MyAO([1])],['ArrayObject','getArrayCopy',fn() => new MyAO([5])],['Exception','getMessage',fn() => new Exception('em')],['Exception','getMessage',fn() => new RuntimeException('rm')],['ArrayIterator','current',fn() => new ArrayIterator([8])],['SplStack','top',function () { $s = new SplStack; $s->push(4); return $s; }],['Closure','bindTo',fn() => fn() => 1],['Closure','__invoke',fn() => fn() => 'ci'],['Closure','call',fn() => fn() => 1],['DateTime','format',fn() => new DateTime('2020-02-03')],['En','lab',fn() => En::B],['En','sm',fn() => null],['En','epv',fn() => En::A],['En','cases',fn() => null],['En','from',fn() => null],['En','tryFrom',fn() => null],['SplObjectStorage','count',fn() => new SplObjectStorage]];
foreach ($in as [$c, $m, $mk]) {
  t(++$i . "[$c::$m cc]", fn() => cc((new ReflectionMethod($c, $m))->getClosure($mk())));
  t(++$i . "[$c::$m ()]", function () use ($c, $m, $mk) { $r = (new ReflectionMethod($c, $m))->getClosure($mk())($c === 'En' ? 'a' : 'Y-m-d'); return is_object($r) ? get_class($r) : $r; });
  t(++$i . "[$c::$m null]", fn() => cc((new ReflectionMethod($c, $m))->getClosure()));
  t(++$i . "[$c::$m bindTo(null)]", fn() => cc((new ReflectionMethod($c, $m))->getClosure($mk())->bindTo(null)));
  t(++$i . "[$c::$m bindTo(same)]", fn() => cc((new ReflectionMethod($c, $m))->getClosure($mk())->bindTo($mk())));
  t(++$i . "[$c::$m bindTo(std)]", fn() => cc((new ReflectionMethod($c, $m))->getClosure($mk())->bindTo(new stdClass)));
  t(++$i . "[$c::$m bindTo(same,cls)]", fn() => cc((new ReflectionMethod($c, $m))->getClosure($mk())->bindTo($mk(), $c)));
}
