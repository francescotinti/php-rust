<?php
function t($f) { try { var_dump($f()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
interface I {} interface J extends I {} class A implements J {} class B extends A {} trait T {} enum En: int implements I { case X = 1; }
abstract class Ab { abstract function foo(); static function st() { return 's'; } function two($a, $b) {} private function pv() { return 'pv'; } }
class Co extends Ab { function foo() { return 'foo'; } }
$m = new ReflectionMethod('Ab', 'foo'); $s = new ReflectionMethod('Ab', 'st'); $f = new ReflectionMethod('Co', 'foo'); $two = new ReflectionMethod('Ab', 'two'); $pv = new ReflectionMethod('Ab', 'pv');
t(fn() => $m->invoke(new Co)); t(fn() => $m->invokeArgs(new Co, [])); t(fn() => $m->invoke(null)); t(fn() => $s->invoke(null)); t(fn() => $s->invoke(new Co)); t(fn() => $s->invokeArgs());
t(fn() => $f->invoke(true)); t(fn() => $f->invoke('Co')); t(fn() => $f->invoke()); t(fn() => $f->invoke(null)); t(fn() => $f->invoke(new stdClass)); t(fn() => $f->invoke(new Co)); t(fn() => $f->invoke(new Co, 1, 2));
t(fn() => $f->invokeArgs(new Co, true)); t(fn() => $f->invokeArgs(new Co)); t(fn() => $f->invokeArgs(new Co, [1], 3)); t(fn() => $two->invoke(new Co)); t(fn() => $two->invokeArgs(new Co, [1])); t(fn() => $pv->invoke(new Co));
t(fn() => (new ReflectionClass('Co'))->newInstance(1)); class N2 { function __construct($a, $b) {} } t(fn() => (new ReflectionClass('N2'))->newInstance(1)); t(fn() => (new ReflectionClass('N2'))->newInstanceArgs([]));
t(fn() => (new ReflectionFunction(function ($a, $b) {}))->invoke(1)); t(fn() => (new ArrayIterator([2, 1]))->uasort(function ($a, $b, $c) { return 0; }));
class P { public $pub; private $priv; static $st; }
t(fn() => (new ReflectionProperty('Nope', 'x'))->name); t(fn() => (new ReflectionProperty(5, 'x'))->name); t(fn() => (new ReflectionProperty('P', 'nope'))->name); t(fn() => (new ReflectionProperty('P', 'priv'))->name); t(fn() => (new ReflectionProperty(new P, 'pub'))->class); t(fn() => (new ReflectionProperty('p', 'pub'))->class); t(fn() => (new ReflectionProperty([], 'pub'))->class); t(fn() => (new ReflectionProperty('T', 'x'))->class);
function fn1($a, $b = 2) {}
t(fn() => (new ReflectionParameter('fn1', 0))->name); t(fn() => (new ReflectionParameter('fn1', 'b'))->name); t(fn() => (new ReflectionParameter('fn1', 5))->name); t(fn() => (new ReflectionParameter('fn1', 'zz'))->name); t(fn() => (new ReflectionParameter('fn1', -1))->name);
t(fn() => (new ReflectionParameter('nofn', 0))->name); t(fn() => (new ReflectionParameter(['Nope', 'm'], 0))->name); t(fn() => (new ReflectionParameter(['Ab', 'nom'], 0))->name); t(fn() => (new ReflectionParameter(['ab', 'two'], 1))->name); t(fn() => (new ReflectionParameter([new Co, 'two'], 'a'))->name);
t(fn() => (new ReflectionParameter(1, 0))->name); t(fn() => (new ReflectionParameter('fn1'))->name); t(fn() => (new ReflectionParameter(function ($q) {}, 0))->name); t(fn() => (new ReflectionParameter(new stdClass, 0))->name); t(fn() => (new ReflectionParameter(['Ab'], 0))->name); t(fn() => (new ReflectionParameter('Ab::two', 0))->name); t(fn() => (new ReflectionParameter('fn1', '1'))->name);
t(fn() => new ReflectionMethod('Nope', 'foo')); t(fn() => new ReflectionMethod('Co', 'nope')); t(fn() => (new ReflectionMethod('co', 'FOO'))->name);
