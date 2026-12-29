<?php
function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { public $p = 1; private $q = 2; public int $t; public static $s = 5; }
class B extends A {}
class O { public $p = 9; }
enum E: int { case X = 0; }
$p = new ReflectionProperty('A', 'p'); $q = new ReflectionProperty('A', 'q'); $tt = new ReflectionProperty('A', 't'); $s = new ReflectionProperty('A', 's');
t(fn() => $p->getValue()); t(fn() => $p->getValue(null)); t(fn() => $p->getValue(new O)); t(fn() => $p->getValue(new B)); t(fn() => $p->getValue(new A));
t(fn() => $q->getValue(new B)); t(fn() => $q->getValue(new O)); t(fn() => $p->getValue(1)); t(fn() => $p->getValue('A'));
t(fn() => $s->getValue()); t(fn() => $s->getValue(new O)); t(fn() => $s->getValue(3));
t(fn() => $tt->isInitialized()); t(fn() => $tt->isInitialized(null)); t(fn() => $tt->isInitialized(new O)); t(fn() => $tt->isInitialized(new B)); t(fn() => $s->isInitialized()); t(fn() => $s->isInitialized(new O)); t(fn() => $tt->isInitialized(1));
t(fn() => $p->setValue(new O, 3)); t(fn() => $p->setValue(null, 3)); t(fn() => $p->setValue(new B, 3)); t(fn() => $p->setValue(1, 3)); t(fn() => $p->setValue(true, 3));
t(fn() => $p->getRawValue(new O)); t(fn() => $p->getRawValue(new B));
t(fn() => (new ReflectionProperty('E', 'value'))->setValue(E::X, 1)); t(fn() => (new ReflectionProperty('E', 'name'))->setValue(E::X, 'a')); t(fn() => (new ReflectionProperty('E', 'value'))->getValue(E::X));
echo E::X->value, "\n";
