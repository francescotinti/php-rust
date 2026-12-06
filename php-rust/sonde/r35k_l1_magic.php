<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class A { public $log = []; function __construct(public $v = 'v0') { $this->log[] = 'ctor'; } function __destruct() { echo '[d:' . $this->v . ']'; } function __invoke($x = 'i') { return 'inv/' . $x . '/' . static::class; }
  function __toString() { return 'str/' . static::class; } function __get($n) { return 'get/' . $n . '/' . static::class; } function __set($n, $v) { $this->log[] = "set $n"; } function __isset($n) { return $n === 'yes'; }
  function __call($n, $a) { return 'call/' . $n . '/' . json_encode($a) . '/' . static::class; } static function __callStatic($n, $a) { return 'cs/' . $n . '/' . static::class; }
  function __clone() { $this->v .= 'c'; } function __serialize(): array { return ['v' => $this->v]; } function __unserialize(array $d): void { $this->v = $d['v'] . 'u'; } private function hid() { return 'hid/' . static::class; } }
class B extends A { function __invoke($x = 'bi') { return 'B.inv'; } function __toString() { return 'B.str'; } function __get($n) { return 'B.get'; } function __call($n, $a) { return 'B.call/' . $n; } function __destruct() { echo '[Bd:' . $this->v . ']'; } }
$i = 0;
foreach (['A', 'B'] as $on) {
  $mk = fn() => new $on('o' . $on);
  foreach (['__invoke', '__toString', '__serialize', '__clone', '__destruct', 'hid'] as $mn)
    t(++$i . "[$on $mn]", function () use ($mk, $mn) { $o = $mk(); $c = (new ReflectionMethod('A', $mn))->getClosure($o); $r = $c(); return [cc($c), $r, $o->v]; });
  t(++$i . "[$on __get]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', '__get'))->getClosure($o); return [cc($c), $c('zz'), $c(...['n' => 'q'])]; });
  t(++$i . "[$on __set]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', '__set'))->getClosure($o); $c('k', 1); return [cc($c), $o->log]; });
  t(++$i . "[$on __isset]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', '__isset'))->getClosure($o); return [$c('yes'), $c('no')]; });
  t(++$i . "[$on __call]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', '__call'))->getClosure($o); return [cc($c), $c('nm', [1, 2])]; });
  t(++$i . "[$on __callStatic]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', '__callStatic'))->getClosure($o); return [cc($c), $c('nm', [1, 2])]; });
  t(++$i . "[$on __callStatic noobj]", function () { $c = (new ReflectionMethod('A', '__callStatic'))->getClosure(); return [cc($c), $c('nm', [])]; });
  t(++$i . "[$on __unserialize]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', '__unserialize'))->getClosure($o); $c(['v' => 'n']); return $o->v; });
  t(++$i . "[$on __construct again]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', '__construct'))->getClosure($o); $c('re'); $c(...['v' => 'nm']); return [$o->v, $o->log]; });
  t(++$i . "[$on magic-only name]", fn() => (new ReflectionMethod('A', 'nope'))->getClosure($mk()));
  t(++$i . "[$on hasMethod]", fn() => [(new ReflectionClass($on))->hasMethod('nope'), (new ReflectionClass($on))->hasMethod('HID'), method_exists($on, 'hid')]);
  t(++$i . "[$on invoke __invoke]", function () use ($mk) { return (new ReflectionMethod('A', '__invoke'))->invoke($mk(), 'zz'); });
  t(++$i . "[$on invoke __toString]", function () use ($mk) { return (new ReflectionMethod($on = 'A', '__toString'))->invoke($mk()); });
  t(++$i . "[$on invoke hid]", function () use ($mk) { return (new ReflectionMethod('A', 'hid'))->invoke($mk()); });
  t(++$i . "[$on setAccessible hid]", function () use ($mk) { $m = new ReflectionMethod('A', 'hid'); return [$m->invoke($mk()), $m->getClosure($mk())(), $m->invokeArgs($mk(), [])]; });
  t(++$i . "[$on closure __invoke as callable]", function () use ($mk) { $c = (new ReflectionMethod('A', '__invoke'))->getClosure($mk()); return [array_map($c, ['p', 'q']), call_user_func($c, 'r'), call_user_func_array($c, ['x' => 's']), is_callable($c)]; });
  t(++$i . "[$on RM of __invoke via object]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod($o, '__invoke'))->getClosure($o); return [cc($c), $c()]; });
  t(++$i . "[$on fromCallable(obj) vs getClosure]", function () use ($mk) { $o = $mk(); $c = Closure::fromCallable($o); return [cc($c), $c('fc')]; });
  t(++$i . "[$on RF of closure getClosure]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', 'hid'))->getClosure($o); $d = (new ReflectionFunction($c))->getClosure(); return [cc($d), $d(), $c == $d]; });
  t(++$i . "[$on RM Closure::__invoke]", function () use ($mk) { $o = $mk(); $c = (new ReflectionMethod('A', 'hid'))->getClosure($o); $m = new ReflectionMethod($c, '__invoke'); return [$m->class, $m->name, $m->invoke($c)]; });
}
function plain($a, $b = 2) { return [$a, $b]; }
t(++$i . '[RF plain]', function () { $c = (new ReflectionFunction('plain'))->getClosure(); return [cc($c), $c(1), $c(...['b' => 3, 'a' => 4])]; });
t(++$i . '[RF plain hole]', fn() => (new ReflectionFunction('plain'))->getClosure()(...['b' => 3]));
t(++$i . '[RF strlen]', function () { $c = (new ReflectionFunction('strlen'))->getClosure(); return [cc($c), $c('abc')]; });
t(++$i . '[RF closure]', function () { $f = function ($q) { return $q . static::class; }; $c = (new ReflectionFunction(Closure::bind($f, null, 'A')))->getClosure(); return [cc($c), $c('z')]; });
t(++$i . '[RF invoke]', fn() => [(new ReflectionFunction('plain'))->invoke(9), (new ReflectionFunction('plain'))->invokeArgs([8, 7])]);
echo "\n#end\n";
