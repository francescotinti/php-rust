<?php
function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
enum E { case A; function foo() {} const K = 1; public static function sm($p) {} } class C { function foo($p) {} const K = 1; public $x; }
t(fn() => (new ReflectionEnum(E::class))->getMethod('foo')->getDeclaringClass());
t(fn() => (new ReflectionClass(E::class))->getMethod('foo')->getDeclaringClass());
t(fn() => (new ReflectionMethod('E', 'foo'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('E', 'cases'))->getDeclaringClass());
t(fn() => (new ReflectionClassConstant('E', 'K'))->getDeclaringClass());
t(fn() => (new ReflectionClassConstant('E', 'A'))->getDeclaringClass());
t(fn() => (new ReflectionEnumUnitCase('E', 'A'))->getEnum());
t(fn() => (new ReflectionEnumUnitCase('E', 'A'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('E', 'sm'))->getParameters()[0]->getDeclaringClass());
t(fn() => (new ReflectionProperty('E', 'name'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('C', 'foo'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('C', 'foo'))->getParameters()[0]->getDeclaringClass());
t(fn() => (new ReflectionClassConstant('C', 'K'))->getDeclaringClass());
t(fn() => (new ReflectionProperty('C', 'x'))->getDeclaringClass());
t(fn() => (new ReflectionMethod('E', 'foo'))->getDeclaringClass()->getName());
