<?php
function t($l,$f){ echo "#$l "; try{ $r=$f(); echo json_encode($r instanceof Traversable ? iterator_to_array($r) : $r),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),' @',$e->getLine(),' tr=',json_encode(array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'/'.count($f['args']??[]), array_slice($e->getTrace(),0,3))),"\n"; } }

function f3($a, $b, $c = 3) { return [$a,$b,$c, func_num_args()]; }
function gen2($a, $b) { yield $a; yield $b; }
function gen3($a, $b = 2, ...$r) { yield $a; yield $b; yield from $r; }
function ty(int $a, string $b, ?A $c = null) { return [$a,$b]; }
class A { public $log=[]; function __construct(public $x = 1, public $y = 2) {} function m($a, $b) { return [$a,$b]; } static function s($a, $b) { return [$a,$b]; } function g($a, $b) { yield $a; yield $b; } static function sg($a, $b) { yield $a => $b; }
  function __call($n, $a) { return [$n, $a]; } static function __callStatic($n, $a) { return ['S'.$n, $a]; } function __destruct() { } }
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } }
class R { function __construct($a, $b) { echo "ctor "; } }
$cl = function($a, $b) { return [$a,$b]; };
$gcl = function($a, $b) { yield $a; yield $b; };
$sgcl = static function($a, $b) { yield $a; yield $b; };
$arrow = fn($a, $b) => [$a, $b];
t(1, fn()=> f3(b: 2));
t(2, fn()=> f3(c: 2));
t(3, fn()=> gen2(1));
t(4, fn()=> gen2(b: 1));
t(5, fn()=> gen2());
t(6, fn()=> gen3());
t(7, fn()=> gen3(b: 5));
t(8, fn()=> (new A)->g(1));
t(9, fn()=> (new A)->g(b: 1));
t(10, fn()=> A::sg(1));
t(11, fn()=> A::sg(b: 1));
t(12, fn()=> $gcl(1));
t(13, fn()=> $sgcl(1));
t(14, fn()=> call_user_func_array($gcl, ['b'=>1]));
t(15, fn()=> call_user_func_array([new A,'g'], ['b'=>1]));
t(16, fn()=> call_user_func_array('A::sg', [1]));
t(17, fn()=> array_map('gen2', [1,2]));
t(18, fn()=> iterator_to_array(gen2(1)));
t(19, function(){ foreach (gen2(1) as $v) { echo $v; } return 'done'; });
t(20, function(){ $g = (function(){ yield 0; yield from gen2(1); })(); return iterator_to_array($g, false); });
t(21, function(){ $g = gen2(...); return $g(1); });
t(22, function(){ $g = (new A)->g(...); return $g(...['b'=>1]); });
t(23, fn()=> f3(b: new D('arg')));
t(24, fn()=> gen2(new D('garg')));
t(25, function(){ try { return f3(b: new D('fin')); } finally { echo "F "; } });
t(26, function(){ try { return gen2(new D('gfin')); } finally { echo "F "; } });
t(27, fn()=> new R(b: 1));
t(28, fn()=> new R(1));
t(29, fn()=> ty(b: 'x'));
t(30, fn()=> ty(b: [], c: 5));
t(31, fn()=> ty(a: 'zz', c: 5));
t(32, fn()=> ty(c: 'bad'));
t(33, fn()=> ty(c: new A, b: []));
t(34, fn()=> (new A)->m(b: 1));
t(35, fn()=> A::s(b: 1));
t(36, fn()=> (new A)->nope(b: 1));
t(37, fn()=> A::nope(b: 1));
t(38, fn()=> $cl(...['b'=>1]));
t(39, fn()=> $arrow(...['b'=>1]));
t(40, fn()=> call_user_func_array($arrow, ['b'=>1]));
t(41, fn()=> call_user_func_array($cl->bindTo(new A, A::class), ['b'=>1]));
t(42, fn()=> call_user_func_array(Closure::fromCallable([new A,'m']), ['b'=>1]));
t(43, fn()=> call_user_func_array([new A,'m'], ['b'=>1]));
t(44, fn()=> call_user_func_array('A::s', ['b'=>1]));
t(45, fn()=> (new ReflectionFunction('gen2'))->invoke(1));
