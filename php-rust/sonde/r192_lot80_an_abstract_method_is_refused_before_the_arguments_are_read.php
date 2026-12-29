<?php
function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { function m() { return 'm'; } static function sm() { return 'sm'; } }
class B extends A {} class O {}
abstract class Ab { abstract function foo(); }
$m = new ReflectionMethod('Ab', 'foo'); $sm = new ReflectionMethod('A', 'sm'); $im = new ReflectionMethod('A', 'm');
t(fn() => $m->invoke(true)); t(fn() => $m->invoke(null)); t(fn() => $m->invokeArgs(true, [])); t(fn() => $m->invoke());
t(fn() => $im->invoke(true)); t(fn() => $im->invoke(1.5)); t(fn() => $im->invoke('x')); t(fn() => $im->invoke([])); t(fn() => $im->invoke(null)); t(fn() => $im->invoke(new O)); t(fn() => $im->invoke(new B)); t(fn() => $im->invoke());
t(fn() => $sm->invoke(true)); t(fn() => $sm->invoke(null)); t(fn() => $sm->invoke(new O)); t(fn() => $im->invokeArgs(new A, 3)); t(fn() => $im->invokeArgs(1, [])); t(fn() => $im->invokeArgs(new A, [], 1)); t(fn() => $im->invokeArgs(new B, []));
