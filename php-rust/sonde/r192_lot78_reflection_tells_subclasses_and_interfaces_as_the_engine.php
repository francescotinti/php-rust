<?php
function t($f) { try { var_dump($f()); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
interface I {} interface J extends I {} class A implements J {} class B extends A {} trait T {} enum En: int implements I { case X = 1; }
abstract class Ab { abstract function foo(); static function st() { return 's'; } function two($a, $b) {} private function pv() { return 'pv'; } }
class Co extends Ab { function foo() { return 'foo'; } }
$rb = new ReflectionClass('B');
t(fn() => $rb->implementsInterface('I')); t(fn() => $rb->implementsInterface('i')); t(fn() => $rb->implementsInterface('\\I')); t(fn() => $rb->implementsInterface(new ReflectionClass('J')));
t(fn() => $rb->implementsInterface('A')); t(fn() => $rb->implementsInterface('a')); t(fn() => $rb->implementsInterface('Nope')); t(fn() => $rb->implementsInterface('T')); t(fn() => $rb->implementsInterface('En'));
t(fn() => (new ReflectionClass('I'))->implementsInterface('I')); t(fn() => (new ReflectionClass('En'))->implementsInterface('UnitEnum')); t(fn() => $rb->implementsInterface(new ReflectionClass('A')));
t(fn() => $rb->isSubclassOf('A')); t(fn() => $rb->isSubclassOf('a')); t(fn() => $rb->isSubclassOf('B')); t(fn() => $rb->isSubclassOf('b')); t(fn() => $rb->isSubclassOf('I')); t(fn() => $rb->isSubclassOf('\\A'));
t(fn() => $rb->isSubclassOf(new ReflectionClass('A'))); t(fn() => $rb->isSubclassOf('Nope')); t(fn() => $rb->isSubclassOf('T')); t(fn() => $rb->isSubclassOf(new ReflectionObject(new A))); t(fn() => $rb->isSubclassOf('\\Nope'));
t(fn() => (new ReflectionObject(new B))->isSubclassOf('A')); t(fn() => (new ReflectionClass('J'))->isSubclassOf('I')); t(fn() => (new ReflectionClass('I'))->isSubclassOf('I'));
