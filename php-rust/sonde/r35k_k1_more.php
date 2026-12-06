<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class Box { private $v = 'bv'; protected static $reg = ['r']; function it() { return new ArrayIterator([1, 2, 3]); } }
class MyAO extends ArrayObject { private $mine = 'mine'; } class MyEx extends RuntimeException { private $x = 'ex'; } class MyIt extends ArrayIterator { private $p = 'ip'; }
enum En { case A; const C = 'enc'; }
$i = 0;
$fns = ['this' => function () { return get_class($this); }, 'static' => static function () { return static::class; }, 'arrow' => fn() => [static::class, get_class($this)], 'none' => function () { return 'none'; }, 'scls' => function () { return self::class . '/' . static::class; }];
$objs = ['ao' => fn() => new ArrayObject([1]), 'myao' => fn() => new MyAO([1]), 'ex' => fn() => new Exception('e'), 'myex' => fn() => new MyEx('e'), 'dt' => fn() => new DateTime('2020-01-01'), 'sos' => fn() => new SplObjectStorage, 'std' => fn() => new stdClass, 'gen' => fn() => (function () { yield 1; })(), 'clo' => fn() => function () {}, 'en' => fn() => En::A, 'box' => fn() => new Box, 'myit' => fn() => new MyIt([1]), 'wm' => fn() => new WeakMap, 'rc' => fn() => new ReflectionClass('Box'), 'null' => fn() => null];
foreach ($fns as $fl => $f) foreach ($objs as $ol => $mk) {
  t(++$i . "[$fl bind($ol)]", function () use ($f, $mk) { $g = Closure::bind($f, $mk()); return [cc($g), $g ? $g() : null]; });
  t(++$i . "[$fl bind($ol, obj)]", function () use ($f, $mk) { $o = $mk(); $g = $o === null ? Closure::bind($f, null, 'Box') : Closure::bind($f, $o, $o); return [cc($g), $g ? $g() : null]; });
  t(++$i . "[$fl bind($ol, class-string)]", function () use ($f, $mk) { $o = $mk(); $g = Closure::bind($f, $o, $o ? get_class($o) : 'static'); return [cc($g), $g ? $g() : null]; });
  t(++$i . "[$fl call($ol)]", function () use ($f, $mk) { $o = $mk(); return $o === null ? 'skip' : $f->call($o); });
  t(++$i . "[$fl bind(null, class of $ol)]", function () use ($f, $mk) { $o = $mk(); $g = Closure::bind($f, null, $o ? get_class($o) : null); return [cc($g), $g ? $g() : null]; });
}
t(++$i . '[myao private]', fn() => Closure::bind(fn() => $this->mine, new MyAO, MyAO::class)());
t(++$i . '[myao private via call]', fn() => (function () { return $this->mine . count($this); })->call(new MyAO([1, 2])));
t(++$i . '[myex private]', fn() => Closure::bind(fn() => [$this->x, $this->message, $this->getMessage()], new MyEx('mm'), MyEx::class)());
t(++$i . '[ex message via RuntimeException scope]', fn() => Closure::bind(fn() => $this->message, new MyEx('mm'), RuntimeException::class)());
t(++$i . '[ex message via Exception scope]', fn() => Closure::bind(fn() => $this->message, new MyEx('mm'), 'Exception')());
t(++$i . '[ex set message user subclass scope]', function () { $e = new MyEx('a'); Closure::bind(function () { $this->message = 'changed'; $this->code = 5; }, $e, MyEx::class)(); return [$e->getMessage(), $e->getCode()]; });
t(++$i . '[ex call set]', function () { $e = new MyEx('a'); (function () { $this->message = 'viacall'; })->call($e); return $e->getMessage(); });
t(++$i . '[myit]', fn() => Closure::bind(fn() => $this->p . count($this), new MyIt([1, 2]), MyIt::class)());
t(++$i . '[callbacks inside bound]', fn() => Closure::bind(function () { $a = [3, 1, 2]; usort($a, fn($x, $y) => $x <=> $y); return [array_map(fn($x) => $x . $this->v, $a), iterator_to_array(new CallbackFilterIterator($this->it(), fn($x) => $x > 1 && $this->v), false), static::$reg]; }, new Box, Box::class)());
t(++$i . '[callbacks inside dummy]', fn() => Closure::bind(function () { $a = [3, 1, 2]; usort($a, fn($x, $y) => $x <=> $y); return [array_map(fn($x) => $x . get_class($this), $a), iterator_to_array(new CallbackFilterIterator($this->it(), fn($x) => $x > 1), false)]; }, new Box)());
t(++$i . '[ao uasort bound]', fn() => Closure::bind(function () { $this->uasort(fn($a, $b) => $b <=> $a); return $this->getArrayCopy(); }, new MyAO([1, 3, 2]), MyAO::class)());
t(++$i . '[ao uasort method closure]', function () { $o = new MyAO([1, 3, 2]); $o->uasort((new Cmp)->c(...)); return array_values($o->getArrayCopy()); });
class Cmp { function c($a, $b) { return $b <=> $a; } static function s($a, $b) { return $a <=> $b; } }
t(++$i . '[ao uksort static fcc]', function () { $o = new ArrayObject(['b' => 1, 'a' => 2]); $o->uksort(Cmp::s(...)); return $o->getArrayCopy(); });
t(++$i . '[ai callback filter method]', fn() => iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1, 2, 3]), [new Filt, 'odd']), false));
class Filt { function odd($v) { return $v % 2; } function gen() { foreach ([1, 2] as $x) yield $x => $this->odd($x); } }
t(++$i . '[iterator_apply]', function () { $it = new ArrayIterator([1, 2]); $n = 0; iterator_apply($it, function () use (&$n, $it) { $n += $it->current(); return true; }); return $n; });
t(++$i . '[sos walk]', function () { $s = new SplObjectStorage; $s[new Box] = 1; $r = []; foreach ($s as $o) $r[] = Closure::bind(fn() => $this->v, $o, Box::class)(); return $r; });
t(++$i . '[enum bind]', fn() => [Closure::bind(fn() => self::C . $this->name, En::A, En::class)(), (fn() => $this->name)->call(En::A)]);
t(++$i . '[enum scope only]', fn() => Closure::bind(static fn() => self::C . count(self::cases()), null, En::class)());
t(++$i . '[scope Closure str]', function () { $g = Closure::bind(fn() => 1, null, 'Closure'); return cc($g); });
t(++$i . '[scope closure obj]', function () { $g = Closure::bind(fn() => 1, null, fn() => 2); return cc($g); });
t(++$i . '[bindTo($closure)]', function () { $c = function () { return get_class($this); }; $g = $c->bindTo(fn() => 1); return [cc($g), $g ? $g() : null]; });
t(++$i . '[get_class top fn]', fn() => get_class());
t(++$i . '[gen bound]', fn() => iterator_to_array(Closure::bind(function () { yield $this->v; yield static::class; yield self::class; }, new Box, Box::class)()));
t(++$i . '[gen dummy]', fn() => iterator_to_array(Closure::bind(function () { yield get_class($this); yield static::class; }, new Box)()));
