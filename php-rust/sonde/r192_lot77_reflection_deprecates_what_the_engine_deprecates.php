<?php
function t($f) { try { $r = $f(); echo is_scalar($r) || $r === null ? var_export($r, true) : gettype($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

class D { const K = 1; public $p; static $s = 1; function m(D $x) {} private function q() {} }
$rc = new ReflectionClass('D');
var_dump($rc->getConstant('K'), $rc->getConstant('missing'));
$rp = new ReflectionProperty('D', 'p'); $rp->setAccessible(true);
$rm = new ReflectionMethod('D', 'q'); $rm->setAccessible(true);
var_dump((new ReflectionParameter(['D', 'm'], 0))->getClass()->getName());
var_dump((new ReflectionMethod('D::m'))->getName(), ReflectionMethod::createFromMethodName('D::m')->getName());
$rs = new ReflectionProperty('D', 's'); $rs->setValue('x', 2); var_dump(D::$s); $rs->setValue(null, 3); var_dump(D::$s); $rs->setValue(new D, 4); var_dump(D::$s);
var_dump((new ReflectionFunction('strlen'))->isDisabled());
