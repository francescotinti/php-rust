<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct(int $a=1,string $b="s"){$this->p=['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function m(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} static function s(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m(int $a=1,string $b="s"){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>(new $cc(...[10,11],...[],...[12]))->p);
t(fn()=>[$o,'m'](...[13,14,'r'=>15,'b'=>16],...['a'=>17,'zz'=>18]));
t(fn()=>$cl(...[],...new ArrayIterator([19,20,'r'=>21]),...[22,'a'=>23,'c'=>24]));
t(fn()=>$cc::s(...new ArrayIterator([])));
t(fn()=>'C::s'(25,...[],...[26,27]));
t(fn()=>$cc::$ss(...[],...[28,29,'d'=>30]));
t(fn()=>$fc(31,32,...new ArrayIterator([33,'zz'=>34,'d'=>35]),...[36,'c'=>37,'r'=>38],...gen([39,40,'d'=>41,'r'=>42])));
t(fn()=>$o(...['c'=>43],...new ArrayIterator([44,'d'=>45]),...[46]));
t(fn()=>$cc::$ss(47,...[48,'a'=>49]));
t(fn()=>$fc(...gen([50,51,'c'=>52]),...['r'=>53],...gen([54])));
t(fn()=>$M->zz(...[],...[55,56],...[57,'a'=>58]));
t(fn()=>$cc::$ss(59,60,...gen([61,'r'=>62,'b'=>63])));
t(fn()=>(new E(...[64,65,'a'=>66,'b'=>67],a: 68))->p);
t(fn()=>E::s(...[69,70],...[],...[71,72,'r'=>73],a: 74));
t(fn()=>(new D(...[75,76,'r'=>77,'zz'=>78],...new ArrayIterator([79,80,'zz'=>81]),...gen([82,83,'d'=>84,'zz'=>85])))->p);
t(fn()=>$M->zz(...['zz'=>86],...['a'=>87],...[88,89,'a'=>90,'d'=>91]));
t(fn()=>(new C(...[92,'c'=>93],...['b'=>94],...[],c: 95))->p);
t(fn()=>(new $cc(...[96,97]))->p);
t(fn()=>(new E(98,...gen(['d'=>99,'c'=>100]),...[101,102,'a'=>103,'r'=>104],...gen([105,106,'a'=>107])))->p);
t(fn()=>$fc(...[108,109,'a'=>110]));
t(fn()=>$fs(...[111,112,'c'=>113],...[114,'r'=>115,'b'=>116],...['c'=>117]));
t(fn()=>$fs(118,119,...gen([120,121])));
t(fn()=>$o(122,123,...[124,125,'d'=>126],...new ArrayIterator([127,128,'zz'=>129])));
t(fn()=>$cc::$ss(130,131,...new ArrayIterator(['zz'=>132,'b'=>133])));
t(fn()=>$o->viaSelf(...[],...gen([134])));
t(fn()=>$o->m(...gen([135,'r'=>136]),...gen([137,138,'zz'=>139]),...[140]));
t(fn()=>[$o,'m'](141,142,...[143],...['b'=>144],...[145,146,'r'=>147]));
t(fn()=>$cc::$ss(...[148,'c'=>149,'r'=>150],...[151,'b'=>152],...[153,154]));
t(fn()=>f(155,...[],...[156,'c'=>157]));
t(fn()=>(new D(158,...[159,'zz'=>160],...[]))->p);
t(fn()=>C::s(161,...gen([162,'r'=>163]),...[164,165,'b'=>166],...[167,168,'c'=>169],c: 170));
t(fn()=>$fm(171,172,...[173,174,'zz'=>175]));
t(fn()=>$cc::s(176,177,...gen([178,179]),...[180]));
t(fn()=>$fm(181,182,...[183,'zz'=>184],...['zz'=>185],...new ArrayIterator([186,'d'=>187])));
t(fn()=>C::s(188,189,...new ArrayIterator([190,'r'=>191]),...[192,193,'zz'=>194,'r'=>195],a: 196));
t(fn()=>$fm(197,...[]));
t(fn()=>C::s(...['c'=>198],...gen([199,200,'c'=>201])));
t(fn()=>$fm(...new ArrayIterator([202,203]),...[204,'a'=>205]));
t(fn()=>$fm(...['b'=>206],...[207,208,'c'=>209]));
t(fn()=>$cc::$ss(...[210,'zz'=>211],...[],...[212,'r'=>213,'d'=>214]));
