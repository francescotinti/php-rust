<?php
function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class Bug { private static $untyped; private static int $typed1; private static int $typed2 = 3; public int $inst; public static ?Bug $o; }
class Sub extends Bug { public static string $own; }
$rc = new ReflectionClass(Bug::class); $rs = new ReflectionClass('Sub');
t(fn() => $rc->getStaticPropertyValue('untyped'));
t(fn() => $rc->getStaticPropertyValue('typed1'));
t(fn() => $rc->getStaticPropertyValue('typed1', 1));
t(fn() => $rc->getStaticPropertyValue('typed2'));
t(fn() => $rc->getStaticPropertyValue('typed2', 9));
t(fn() => $rc->getStaticPropertyValue('nope'));
t(fn() => $rc->getStaticPropertyValue('nope', 7));
t(fn() => $rc->getStaticPropertyValue('inst'));
t(fn() => $rc->getStaticPropertyValue('inst', 5));
t(fn() => $rc->getStaticPropertyValue('o'));
t(fn() => $rs->getStaticPropertyValue('own'));
t(fn() => $rs->getStaticPropertyValue('o'));
t(fn() => $rs->getStaticPropertyValue('o', 'd'));
t(fn() => array_keys($rc->getStaticProperties()));
