<?php
namespace {
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
 
#[\Deprecated("use g", since: "1.0")] function f($a = 1) { return $a; }
#[\Deprecated] function gen() { yield 1; }
#[\Deprecated] function &refr() { static $x = 1; return $x; }
#[Other] function other($a) { return $a; }
#[\Deprecated(message: "m" . PHP_EOL)] function expr() { return 1; }
class C { #[\Deprecated] function m($a = 0) { return $a; } #[\Deprecated("s")] static function s() { return static::class; } #[\Deprecated] function __construct() {} #[\Deprecated] function __invoke() { return 'inv'; }
  #[\Deprecated] private function pr() { return 1; } function cp() { return $this->pr(); } #[\Deprecated] function __toString() { return 's'; } #[\Deprecated] function __get($n) { return $n; } #[\Deprecated] function __destruct() {}
  #[\Deprecated] const K = 1; }
class D extends C { function m($a = 0) { return parent::m($a) + 1; } }
trait T { #[\Deprecated] function tm() { return 'tm'; } } class UT { use T; }
interface I { #[\Deprecated] function im(); } class II implements I { function im() { return 1; } }
abstract class AB { #[\Deprecated] abstract function am(); } class ABC extends AB { function am() { return 1; } }
enum E { case A; #[\Deprecated] function em() { return 1; } #[\Deprecated] static function es() { return 2; } }
t(1, fn() => f()); t(2, fn() => f(a: 2)); t(3, fn() => @f()); t(4, fn() => iterator_to_array(gen())); t(5, fn() => refr()); t(6, fn() => other(1)); t(7, fn() => expr());
t(8, fn() => (new C)->m()); t(9, fn() => C::s()); t(10, fn() => (new D)->m(1)); t(11, fn() => D::s()); t(12, fn() => (new D)()); t(13, fn() => (new D)->cp()); t(14, fn() => (string)(new D)); t(15, fn() => (new D)->zz);
t(16, fn() => (new UT)->tm()); t(17, fn() => (new II)->im()); t(18, fn() => (new ABC)->am()); t(19, fn() => E::A->em()); t(20, fn() => E::es());
t(21, fn() => call_user_func('f')); t(22, fn() => call_user_func_array('f', ['a' => 3])); t(23, fn() => array_map('f', [1, 2])); t(24, fn() => f(...)(4)); t(25, fn() => (new C)->m(...)(5)); t(26, fn() => C::s(...)());
t(27, fn() => (new ReflectionFunction('f'))->invoke(6)); t(28, fn() => (new ReflectionMethod('C', 'm'))->invoke(new C, 7)); t(29, fn() => count((new ReflectionFunction('f'))->getAttributes())); t(30, fn() => (new ReflectionFunction('f'))->getAttributes()[0]->getArguments());
t(31, fn() => (new ReflectionFunction('f'))->isDeprecated()); t(32, fn() => usort($GLOBALS['arr'], 'cmpd')); t(33, fn() => f(f(f())));
t(34, function () { set_error_handler(function ($n, $s) { throw new Exception("thrown:$s"); }); try { return f(); } finally { restore_error_handler(); } });
t(35, function () { $n = 0; set_error_handler(function ($no, $s) use (&$n) { if ($n++ < 2) { f(); } echo "[h$n]"; return true; }); try { return f(); } finally { restore_error_handler(); } });
t(36, fn() => C::K); t(37, fn() => [new C, 'm'](8)); t(38, fn() => 'f'(9)); t(39, fn() => \Ns\nf()); t(40, fn() => \Ns\nf2()); t(41, fn() => (function () { yield from gen(); })()->current());
t(42, fn() => array_sum(array_map(fn($x) => f($x), [1, 2]))); t(43, function () { $c = Closure::fromCallable('f'); return $c(); }); t(44, fn() => is_callable('f') && function_exists('f'));
$arr = [2, 1]; #[\Deprecated] function cmpd($a, $b) { return $a <=> $b; }
}
namespace Ns { #[Deprecated] function nf() { return 'nf'; } #[\Deprecated] function nf2() { return 'nf2'; } class Deprecated {} }
