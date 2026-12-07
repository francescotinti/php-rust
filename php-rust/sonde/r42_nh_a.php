<?php
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo "[d{$this->n}]"; } }
function h($n,$s,$f,$l){ echo '[H:', substr($s,0,40), '@', $l, ']'; return true; }
set_error_handler('h');
spl_autoload_register(function($c){ echo "[auto:$c]"; });
function f($a, $b, $c = 3) { return [$a, $b, $c, func_num_args()]; }
function ft(int $a, string $b, ?D $c = null) { return [$a, $b]; }
function fd($a, $b = PHP_INT_SIZE, $c = [1, 2]) { return [$a, $b, $c]; }
function fv($a, $b, ...$r) { return [$a, $b, $r]; }
function fr(&$a, $b) { $a = 'set'; return $b; }
#[\Deprecated("old")] function fdep($a, $b) { return [$a, $b]; }
function gen($a, $b) { echo '[body]'; yield $a; yield $b; }
function gent(int $a, $b) { try { yield $a; } finally { echo '[gfin]'; } }
function gopt($a = 1, $b = 2) { yield $a; yield $b; }
class K { public $p;
  function __construct(public $x, public $y = 2, $z = null) { echo '[ctor]'; }
  function m($a, $b) { return [$a, $b]; }
  static function s($a, $b) { return [$a, $b]; }
  function g($a, $b) { yield $a; yield $b; }
  static function sg($a, $b) { yield $a; }
  function __call($n, $a) { return ['__call', $n, $a]; }
  static function __callStatic($n, $a) { return ['__callStatic', $n, $a]; }
  private function pm($a, $b) { return 'pm'; }
  function __destruct() { echo '[Kd]'; } }
abstract class AB { abstract function am($a, $b); static function mk() { return new class extends AB { function am($a, $b) { return [$a, $b]; } }; } }
interface IF1 { function im($a, $b); } class IM implements IF1 { function im($a, $b) { return [$a, $b]; } }
function t($l, $f) { echo "#$l "; try { $r = $f(); echo json_encode($r instanceof Traversable ? iterator_to_array($r, false) : $r); } catch (Throwable $e) { $tr = $e->getTrace(); echo get_class($e), ':', $e->getMessage(), '@', $e->getLine(), ' tr=', ($tr[0]['function'] ?? '-'), '/', json_encode(array_map(fn($x) => is_object($x) ? get_class($x) : $x, $tr[0]['args'] ?? [])), '/', count($tr); } echo "\n"; }
t(1, function() { return f(b: 2); });
t(2, function() { return f(c: 5, b: 1); });
t(3, function() { return f(c: 5); });
t(4, function() { return f(1, c: 5); });
t(5, function() { return ft(b: 'x'); });
t(6, function() { return ft(b: [], c: new D(1)); });
t(7, function() { return ft(c: new D(2), b: 'q'); });
t(8, function() { return ft(a: 'zz', c: 5); });
t(9, function() { return fd(b: $u); });
t(10, function() { return fd(c: $u, b: w0()); });
t(11, function() { return fv(b: 1, z: 2); });
t(12, function() { return fv(...['b' => 1, 'q' => 2]); });
t(13, function() { $v = 1; $r = fr(b: 2); return [$r, $v]; });
t(14, function() { return fdep(b: 2); });
t(15, function() { return fdep(1); });
t(16, function() { return @fdep(b: 2); });
t(17, function() { return gen(b: 2); });
t(18, function() { return gen(1); });
t(19, function() { $g = gen(1); return 'made'; });
t(20, function() { $g = gen(b: 2); return 'made'; });
t(21, function() { return gent(b: 2); });
t(22, function() { return gent('x'); });
t(23, function() { return gent(a: 'x', b: 1); });
t(24, function() { return gopt(b: 5); });
t(25, function() { return new K(y: 5); });
t(26, function() { return new K(z: 5, y: 1); });
t(27, function() { $c = 'K'; return new $c(y: 5); });
t(28, function() { return new K(...['y' => 5]); });
t(29, function() { return (new K(1))->m(b: 2); });
t(30, function() { return K::s(b: 2); });
t(31, function() { return (new K(1))->g(b: 2); });
t(32, function() { return K::sg(b: 2); });
t(33, function() { return (new K(1))->g(1); });
t(34, function() { return (new K(1))->nope(b: 2); });
t(35, function() { return K::nope(b: 2, a: 1); });
t(36, function() { return call_user_func_array('f', ['b' => 2]); });
t(37, function() { return call_user_func_array([new K(1), 'm'], ['b' => 2]); });
t(38, function() { return call_user_func_array('K::s', ['b' => 2]); });
t(39, function() { return call_user_func_array('gen', ['b' => 2]); });
t(40, function() { return call_user_func_array('gen', [1]); });
t(41, function() { $f = f(...); return $f(...['b' => 2]); });
t(42, function() { $f = (new K(1))->m(...); return $f(...['b' => 2]); });
t(43, function() { $f = K::s(...); return $f(...['c' => 2]); });
t(44, function() { $f = function($a, $b) { return func_get_args(); }; return $f(...['b' => 2]); });
t(45, function() { $f = static fn($a, $b) => [$a, $b]; return $f(...['b' => 2]); });
t(46, function() { $f = Closure::bind(function($a, $b) { return [$this->x, $a, $b]; }, new K(9), K::class); return $f(...['b' => 2]); });
t(47, function() { return AB::mk()->am(b: 2); });
t(48, function() { return (new IM)->im(b: 2); });
t(49, function() { return array_map('gen', [1]); });
t(50, function() { try { return f(b: new D(3)); } finally { echo '[fin]'; } });
t(51, function() { try { return gen(b: new D(4)); } finally { echo '[fin]'; } });
t(52, function() { return (function() { foreach (gen(1) as $v) { echo $v; } return 'n'; })(); });
t(53, function() { return (function() { yield from gen(b: 3); })(); });
t(54, function() { return iterator_to_array((function() { yield 0; yield from gen(1); })(), false); });
t(55, function() { return f(b: 2, a: Undefined\Cls::X); });
t(56, function() { return ft(b: 1.5, a: 2.5); });
t(57, function() { return ft(a: 1.5); });
t(58, function() { $r = new ReflectionFunction('f'); return $r->invokeArgs(['b' => 2]); });
t(59, function() { return (new ReflectionMethod('K', 'm'))->invoke(new K(1), b: 2); });
t(60, function() { return (new ReflectionClass('K'))->newInstance(y: 3); });
