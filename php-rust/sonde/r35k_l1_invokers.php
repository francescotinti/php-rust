<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return $r->getName() . '|' . ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

// PHPUnit / Symfony style private invokers
abstract class Base { private $secret = 'bs'; private function compute($x, $y = 10) { return $x + $y + strlen($this->secret); } protected function hook() { return 'Base.hook/' . static::class; } private static function sfac($n = 'd') { return new static($n); } function __construct(public $n = 'n') {}
  protected function tpl() { return $this->hook() . '|' . $this->compute(1); } abstract protected function impl(); private function &refp() { return $this->secret; } }
class Impl extends Base { private $secret = 'impl-secret'; private function compute($x, $y = 100) { return 'Impl.compute'; } protected function hook() { return 'Impl.hook'; } protected function impl() { return 'Impl.impl/' . $this->n; } }
final class Leaf extends Impl { protected function hook() { return 'Leaf.hook'; } }
function invokePrivate($obj, $class, $name, ...$args) { $m = new ReflectionMethod($class, $name); return $m->invoke($obj, ...$args); }
function invokeArgsP($obj, $class, $name, array $args) { $m = new ReflectionMethod($class, $name); return $m->invokeArgs($obj, $args); }
function closureOf($obj, $class, $name) { $m = new ReflectionMethod($class, $name); return $m->getClosure($obj); }
$i = 0;
foreach (['impl' => new Impl('i'), 'leaf' => new Leaf('l')] as $on => $o) foreach (['Base', 'Impl', 'Leaf'] as $cn) {
  foreach ([['compute', [1]], ['compute', [1, 2]], ['hook', []], ['tpl', []], ['impl', []], ['sfac', ['zz']], ['sfac', []]] as [$mn, $args]) {
    $l = "$on $cn::$mn(" . json_encode($args) . ')';
    t(++$i . "[invoke $l]", fn() => ($r = invokePrivate($o, $cn, $mn, ...$args)) instanceof Base ? get_class($r) . ':' . $r->n : $r);
    t(++$i . "[invokeArgs $l]", fn() => ($r = invokeArgsP($o, $cn, $mn, $args)) instanceof Base ? get_class($r) . ':' . $r->n : $r);
    t(++$i . "[closure $l]", function () use ($o, $cn, $mn, $args) { $c = closureOf($o, $cn, $mn); $r = $c(...$args); return [cc($c), $r instanceof Base ? get_class($r) . ':' . $r->n : $r]; });
    t(++$i . "[closure cufa $l]", function () use ($o, $cn, $mn, $args) { $r = call_user_func_array(closureOf($o, $cn, $mn), $args); return $r instanceof Base ? get_class($r) . ':' . $r->n : $r; });
  }
  t(++$i . "[closure named $on $cn::compute]", fn() => closureOf($o, $cn, 'compute')(...['y' => 1, 'x' => 2]));
  t(++$i . "[closure named cufa $on $cn::compute]", fn() => call_user_func_array(closureOf($o, $cn, 'compute'), ['y' => 1, 'x' => 2]));
  t(++$i . "[closure hole $on $cn::compute]", fn() => closureOf($o, $cn, 'compute')(...['y' => 1]));
  t(++$i . "[refp $on $cn]", function () use ($o, $cn) { $c = closureOf($o, $cn, 'refp'); $r = &$c(); $r = 'changed'; return invokePrivate($o, 'Base', 'compute', 0, 0); });
  t(++$i . "[closure stored map $on $cn]", fn() => array_map(closureOf($o, $cn, 'compute'), [1, 2, 3]));
  t(++$i . "[closure bindTo sibling $on $cn]", function () use ($o, $cn) { $c = closureOf($o, $cn, 'hook'); $d = $c->bindTo(new Leaf('x')); return [cc($d), $d ? $d() : null]; });
  t(++$i . "[closure bindTo Impl $on $cn]", function () use ($o, $cn) { $c = closureOf($o, $cn, 'hook'); $d = $c->bindTo(new Impl('x')); return [cc($d), $d ? $d() : null]; });
  t(++$i . "[closure call $on $cn]", function () use ($o, $cn) { $c = closureOf($o, $cn, 'compute'); return $c->call(new Leaf('y'), 5); });
}
t(++$i . '[abstract Base::impl info]', function () { $m = new ReflectionMethod('Base', 'impl'); return [$m->isAbstract(), $m->class]; });
t(++$i . '[no setAccessible getClosure private]', fn() => (new ReflectionMethod('Base', 'compute'))->getClosure(new Impl)(1));
t(++$i . '[invoke without object non-static]', fn() => (new ReflectionMethod('Base', 'compute'))->invoke(null, 1));
t(++$i . '[invoke unrelated obj]', fn() => (new ReflectionMethod('Impl', 'compute'))->invoke(new stdClass, 1));
t(++$i . '[Impl method on Base-only? leaf->Impl]', fn() => (new ReflectionMethod('Leaf', 'hook'))->getClosure(new Impl)());
t(++$i . '[Leaf::hook invoke on Impl]', fn() => (new ReflectionMethod('Leaf', 'hook'))->invoke(new Impl));
// Doctrine-ish property accessors untouched
t(++$i . '[RP]', function () { $p = new ReflectionProperty('Base', 'secret'); $o = new Leaf; return [$p->getValue($o), (new ReflectionProperty('Impl', 'secret'))->getValue($o)]; });
