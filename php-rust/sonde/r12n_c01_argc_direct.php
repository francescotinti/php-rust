<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

function f($a,$b=2,$c=3){return j([$a,$b,$c,func_num_args(),func_get_args()]);}
function g($a,$b,$c=3,...$r){return j([$a,$b,$c,$r,func_num_args()]);}
function h(int $a,string ...$r){return j([$a,$r,func_num_args()]);}
function k($a=1,$b=[],$c=null){return j([func_num_args(),isset($c)]);}
function dd($a,$b=PHP_INT_SIZE,$c=M_PI>3?'p':'q',$d=[1,2][0]){return j([$a,$b,$c,$d]);}
function early($a,$b=null){if(func_num_args()<2)return 'one';return 'two';}
class A{ function __construct(public $x,public $y=2,public $z=3){} function m($a,$b=2,...$r){return j([$a,$b,$r,func_num_args()]);} static function s($a,$b){return j([$a,$b,func_num_args()]);}
 function __call($n,$a){return j([$n,$a]);} static function __callStatic($n,$a){return j([$n,$a]);} }
abstract class Ab{ abstract function am($a,$b); static function mk(){return new class extends Ab{function am($a,$b=5){return j([$a,$b,func_num_args()]);}};}}
t(fn()=>f(1));
t(fn()=>f(a:1));
t(fn()=>f(1,c:5));
t(fn()=>f(c:5,a:1));
t(fn()=>f(b:5,a:1));
t(fn()=>f(c:5));
t(fn()=>f(b:5));
t(fn()=>f());
t(fn()=>g(1));
t(fn()=>g(a:1));
t(fn()=>g(b:1));
t(fn()=>g(1,c:1));
t(fn()=>g(c:1));
t(fn()=>g(1,2,x:1));
t(fn()=>g(1,2,x:1,c:9));
t(fn()=>g(1,x:1));
t(fn()=>g(x:1));
t(fn()=>g(1,2,3,4,x:1));
t(fn()=>h(1,x:'s'));
t(fn()=>h(x:'s',a:1));
t(fn()=>h(x:'s'));
t(fn()=>h(1,'a',x:[]));
t(fn()=>k(c:1));
t(fn()=>k(b:[1]));
t(fn()=>k());
t(fn()=>dd(1,d:9));
t(fn()=>dd(d:9,a:1));
t(fn()=>early(1));
t(fn()=>early(a:1));
t(fn()=>early(b:1,a:1));
t(fn()=>early(b:1));
t(fn()=>j(new A(1)));
t(fn()=>j(new A(x:1,z:5)));
t(fn()=>j(new A(z:5)));
t(fn()=>j(new A(y:5)));
t(fn()=>j(new A()));
t(fn()=>(new A(1))->m(b:1));
t(fn()=>(new A(1))->m(1,q:1));
t(fn()=>(new A(1))->m(q:1));
t(fn()=>(new A(1))->m(a:1,q:1,b:3));
t(fn()=>A::s(a:1));
t(fn()=>A::s(b:1));
t(fn()=>A::s(b:1,a:2));
t(fn()=>(new A(1))->und(1,q:1));
t(fn()=>A::und(q:1,r:2));
t(fn()=>Ab::mk()->am(a:1));
t(fn()=>Ab::mk()->am(b:1));
t(fn()=>Ab::mk()->am(b:1,a:0));
t(function(){$c=function($a,$b=2,$c=3){return j([$a,$b,$c,func_num_args()]);};return [$c(...['c'=>1,'a'=>0]),$c(...['a'=>0]),call_user_func_array($c,['a'=>1,'b'=>5])];});
t(function(){$c=function($a,$b){return 1;};return $c(...['a'=>0]);});
t(function(){$c=function($a,$b){return 1;};return $c(...['b'=>0]);});
t(function(){$c=fn($a,$b=1,...$r)=>j([$a,$b,$r,func_num_args()]);return [$c(...['z'=>1,'a'=>0]),$c(...[1,2,3,'z'=>1])];});
t(fn()=>f(...[1],...['c'=>2]));
t(fn()=>f(...['a'=>1],...['c'=>2]));
t(fn()=>f(...[],...['c'=>2]));
t(fn()=>g(...[1,2],...[3,4],...['x'=>5]));
t(fn()=>g(1,...[2],...['c'=>5]));
t(fn()=>g(1,...[2,3,4],x:5));
t(fn()=>g(...[1,2,3,4],x:5,y:6));
t(fn()=>(new A(1))->m(...[1],...['q'=>2]));
t(fn()=>A::s(...[1],...['b'=>2]));
t(fn()=>j(new A(...[1],...['z'=>2])));
t(fn()=>f(...new ArrayIterator(['a'=>1,'c'=>2])));
t(fn()=>f(...(function(){yield 'a'=>1;yield 'c'=>2;})()));
t(fn()=>f(...(function(){yield 0=>1;yield 'c'=>2;})()));
t(fn()=>f(...(function(){yield 'c'=>1;yield 0=>2;})()));
t(fn()=>f(...new ArrayIterator([1,2]),...['c'=>3]));
t(fn()=>f(...[1,2],c:3));
t(fn()=>f(...[1,2,3],c:3));
t(fn()=>f(...['1'=>1,'5'=>2]));
t(fn()=>f(...['-1'=>1,'x1'=>2]));
