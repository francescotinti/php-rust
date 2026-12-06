<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class MyAO extends ArrayObject { private $q = 'q'; function own() { return 'own' . $this->q; } }
class U { public $a = 1; }
$i = 0;
$mk = ['ao.count' => fn() => (new ArrayObject([1, 2]))->count(...), 'ao.fc' => fn() => Closure::fromCallable([new ArrayObject([1]), 'count']), 'myao.count' => fn() => (new MyAO([1, 2, 3]))->count(...), 'myao.own' => fn() => (new MyAO)->own(...), 'ex.gm' => fn() => (new Exception('E1'))->getMessage(...), 'ai.cur' => fn() => (new ArrayIterator([7]))->current(...), 'strlen' => fn() => strlen(...), 'fc.strlen' => fn() => Closure::fromCallable('strlen'), 'i2a' => fn() => iterator_to_array(...), 'acount' => fn() => Closure::fromCallable('iterator_count'), 'ao.static' => fn() => Closure::fromCallable('array_map'), 'sos' => fn() => (new SplObjectStorage)->count(...), 'dt' => fn() => DateTime::createFromFormat(...), 'refl' => fn() => (new ReflectionClass('U'))->getName(...), 'usort' => fn() => usort(...), 'ctype' => fn() => Closure::fromCallable('array_walk'), 'sfa' => fn() => SplFixedArray::fromArray(...), 'q' => fn() => (new SplQueue)->isEmpty(...)];
$bind = ['null' => fn() => [null], 'U' => fn() => [new U], 'ao' => fn() => [new ArrayObject([9, 9, 9, 9])], 'myao' => fn() => [new MyAO([5])], 'ex' => fn() => [new Exception('E2')], 'null,U' => fn() => [null, 'U'], 'null,AO' => fn() => [null, 'ArrayObject'], 'ao,AO' => fn() => [new ArrayObject([1]), 'ArrayObject'], 'ao,static' => fn() => [new ArrayObject([4, 4]), 'static'], 'U,U' => fn() => [new U, 'U'], 'myao,MyAO' => fn() => [new MyAO, 'MyAO']];
foreach ($mk as $mn => $m) {
  t(++$i . "[$mn]", fn() => cc($m()));
  foreach ($bind as $bn => $b) {
    t(++$i . "[$mn.bindTo($bn)]", fn() => cc($m()->bindTo(...$b())));
    t(++$i . "[bind($mn,$bn)]", fn() => cc(Closure::bind($m(), ...$b())));
  }
  foreach (['U', 'ao', 'myao', 'ex'] as $bn) t(++$i . "[$mn.call($bn)]", function () use ($m, $bind, $bn) { $r = $m()->call($bind[$bn]()[0], 'abc', 'def'); return is_object($r) ? get_class($r) : $r; });
}
