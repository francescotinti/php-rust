<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class U { private $x = 'ux'; private static $sx = 'usx'; const KC = 'ukc'; }
class MyAO extends ArrayObject { private $mine = 'mine'; }
class MyEx extends Exception { private $sec = 'sec'; }
enum En { case A; case B; const Z = 'z'; private function pv() { return 'enpv'; } }
function gen() { yield 1; }
$objs = ['ao' => fn() => new ArrayObject([1,2]), 'ai' => fn() => new ArrayIterator([1]), 'ex' => fn() => new Exception('m'), 'myao' => fn() => new MyAO([1]), 'myex' => fn() => new MyEx('q'), 'dt' => fn() => new DateTime('2020-01-01'), 'sos' => fn() => new SplObjectStorage, 'std' => fn() => new stdClass, 'gen' => fn() => gen(), 'clo' => fn() => function () {}, 'enum' => fn() => En::A, 'anon' => fn() => new class { private $x = 'ax'; }, 'u' => fn() => new U, 'spl' => fn() => new SplStack, 'err' => fn() => new TypeError('te'), 'dti' => fn() => new DateInterval('P1D'), 'wm' => fn() => new WeakMap, 'sfa' => fn() => new SplFixedArray(2)];
$clos = ['fn' => fn() => get_class($this), 'fun' => function () { return get_class($this) . '|' . static::class; }, 'sfn' => static fn() => static::class, 'gc' => function () { return get_class(); }];
$i = 0;
foreach ($objs as $on => $mk) foreach ($clos as $cn => $f) {
  $o = $mk(); $anon = $on === 'anon';
  $fix = fn($s) => is_string($s) ? preg_replace('/class@anonymous.*/s', 'class@anonymous', $s) : $s;
  t(++$i . "[$cn.bindTo($on)]", fn() => $fix(cc($f->bindTo($o))));
  t(++$i . "[$cn.bindTo($on)()]", function () use ($f, $o, $fix) { $g = $f->bindTo($o); return $g ? $fix($g()) : 'refused'; });
  t(++$i . "[$cn.bindTo($on,obj)]", fn() => $fix(cc($f->bindTo($o, $o))));
  t(++$i . "[$cn.bindTo($on,obj)()]", function () use ($f, $o, $fix) { $g = $f->bindTo($o, $o); return $g ? $fix($g()) : 'refused'; });
  t(++$i . "[$cn.bindTo(null,$on)]", fn() => $fix(cc($f->bindTo(null, $o))));
  t(++$i . "[$cn.bindTo($on,static)]", fn() => $fix(cc($f->bindTo($o, 'static'))));
  t(++$i . "[$cn.call($on)]", fn() => $fix($f->call($o)));
  t(++$i . "[bind($cn,$on,class)]", fn() => $fix(cc(Closure::bind($f, $o, get_class($o)))));
}
