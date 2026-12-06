<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

function h1(int $a, $b, int ...$r){ return func_get_args(); }
function h2($a, string $b = 'd', $c){ return [$a,$b,$c]; }
#[\Deprecated("old")] function h3($a, $b){ return [$a,$b]; }
function h4(&$a, $b, $c=3){ $a='w'; return [$b,$c]; }
function g1($a, $b){ yield $a; yield $b; }
function g2(int $a, $b=2, ...$r){ yield from [$a,$b]; return 9; }
class H { function __construct(public int $a, public $b = 2, public $c) {} static function s($a, $b){ return [$a,$b]; } function m($a, $b){ return [$a,$b]; } function gm($a, $b){ yield $a; }
  static function gs($a, $b){ yield $a; } function __call($n,$a){ return [$n,$a]; } private function pm($a,$b){ return 1; } }
abstract class AH { abstract function am($a,$b); static function mk(){ return new class extends AH { function am($a,$b){ return [$a,$b]; } }; } }
function loc($f){ try{ $r=$f(); return $r instanceof Traversable ? iterator_to_array($r,false) : $r; }catch(Throwable $e){ return [get_class($e),$e->getMessage(),$e->getLine()-__LINE__, array_map(fn($fr)=>($fr['class']??'').($fr['function']??'').':'.count($fr['args']??[]), array_slice($e->getTrace(),0,2))]; } }
t(1, fn()=>loc(fn()=>h1(b: 'x')));
t(2, fn()=>loc(fn()=>h1(b: 'x', a: 'bad')));
t(3, fn()=>loc(fn()=>h1(...['b'=>1])));
t(4, fn()=>loc(fn()=>h2(c: 1)));
t(5, fn()=>loc(fn()=>h2(1, c: [])));
t(6, fn()=>loc(fn()=>h2(b: [], c: 1)));
t(7, fn()=>loc(fn()=>h3(b: 1)));
t(8, fn()=>loc(fn()=>h3(1)));
t(9, function(){ $v=1; return loc(fn()=>h4(b: 2)); });
t(10, function(){ $v=1; $r=loc(fn()=>h4(c: 2, a: $v)); return [$r,$v]; });
t(11, fn()=>loc(fn()=>g1(b: 1)));
t(12, fn()=>loc(fn()=>g1(1)));
t(13, fn()=>loc(fn()=>g2()));
t(14, fn()=>loc(fn()=>g2(b: 1)));
t(15, fn()=>loc(fn()=>g2(r: 1)));
t(16, fn()=>loc(fn()=>iterator_to_array(g1(a: 1))));
t(17, fn()=>loc(fn()=>new H(b: 1, c: 2)));
t(18, fn()=>loc(fn()=>new H(1, c: 2)));
t(19, fn()=>loc(fn()=>new H('x', c: 2)));
t(20, fn()=>loc(fn()=>new H(c: 2, a: 'x')));
t(21, fn()=>loc(fn()=>H::s(b: 1)));
t(22, fn()=>loc(fn()=>(new H(1,2,3))->m(b: 1)));
t(23, fn()=>loc(fn()=>(new H(1,2,3))->gm(b: 1)));
t(24, fn()=>loc(fn()=>H::gs(b: 1)));
t(25, fn()=>loc(fn()=>H::gs(1)));
t(26, fn()=>loc(fn()=>(new H(1,2,3))->pm(b: 1)));
t(27, fn()=>loc(fn()=>(new H(1,2,3))->zz(b: 1)));
t(28, fn()=>loc(fn()=>AH::mk()->am(b: 1)));
t(29, fn()=>loc(fn()=>call_user_func_array('g1', ['b'=>1])));
t(30, fn()=>loc(fn()=>call_user_func_array('H::gs', ['b'=>1])));
t(31, fn()=>loc(fn()=>call_user_func_array([new H(1,2,3),'gm'], [1])));
t(32, fn()=>loc(fn()=>array_map('g1', [1])));
t(33, fn()=>loc(fn()=>iterator_to_array((function(){ yield from g1(1); })(), false)));
t(39, fn()=>loc(function(){ try { return h2(c: 1); } finally { echo '[fin]'; } }));
t(40, fn()=>loc(fn()=>(new ReflectionClass('H'))->newInstance(b: 1, c: 2)));
t(41, fn()=>loc(fn()=>(new ReflectionFunction('g1'))->invoke(1)));
t(42, fn()=>loc(function(){ $g=(fn($a,$b)=>yield $a); return $g(...['b'=>1]); }));
t(43, fn()=>loc(function(){ $g=static function($a,$b){ yield $a; }; return $g(1); }));
t(34, fn()=>loc(fn()=>call_user_func_array(H::s(...), ['b'=>1])));
t(35, fn()=>loc(fn()=>call_user_func_array((new H(1,2,3))->m(...), ['b'=>1])));
t(36, fn()=>loc(fn()=>call_user_func_array(H::gs(...), ['b'=>1])));
t(37, fn()=>loc(fn()=>call_user_func_array(g1(...), ['b'=>1])));
t(38, fn()=>loc(fn()=>call_user_func_array((new H(1,2,3))->zz(...), ['b'=>1])));
t(44, fn()=>loc(fn()=>(H::gs(...))(1)));
t(45, fn()=>loc(fn()=>(new H(1,2,3))->gm(...)(...['b'=>2])));
