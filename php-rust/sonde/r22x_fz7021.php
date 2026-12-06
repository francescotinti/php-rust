<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct(?int $a=null,$b=2,...$r){$this->p=['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m(?int $a=null,$b=2,...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$o(...['zz'=>10]));
t(fn()=>[$o,'m'](...[11,12,'r'=>13]));
t(fn()=>$cl(14,15,...['r'=>16,'zz'=>17]));
t(fn()=>M::zz(...['b'=>18,'c'=>19],r: 20));
t(fn()=>$o->$mm(...new ArrayIterator(['c'=>21]),...[],...new ArrayIterator([22,'b'=>23])));
t(fn()=>f(...[24,'d'=>25],...['b'=>26,'d'=>27],r: 28));
t(fn()=>M::zz(...['d'=>29]));
t(fn()=>$cl(...[],...gen([30,31,'c'=>32]),...[33]));
t(fn()=>$o->$mm(...gen([34,'zz'=>35,'r'=>36])));
t(fn()=>$fs(37,...[38],...new ArrayIterator([39,40,'c'=>41,'d'=>42]),...[43]));
t(fn()=>M::zz(...[44,45,'r'=>46],...new ArrayIterator([47,'r'=>48,'c'=>49])));
t(fn()=>$M->$zz(...[50,51,'d'=>52],...[53,54],...[]));
t(fn()=>$o(...gen([55,56])));
t(fn()=>(new E(...[57,'zz'=>58],r: 59))->p);
t(fn()=>$M->zz(...gen([60,'b'=>61]),...gen([62,63,'d'=>64]),...[],d: 65));
t(fn()=>$M->zz(...[66,'d'=>67,'b'=>68],...[69,70]));
t(fn()=>$cc::s(...gen([71,72]),...[73,74],d: 75));
t(fn()=>$fs(...[76,'c'=>77,'r'=>78]));
t(fn()=>(new D(79,...[80,81]))->p);
t(fn()=>$M->$zz(82,...[83,'d'=>84,'b'=>85]));
t(fn()=>$cl(...gen(['d'=>86,'a'=>87])));
t(fn()=>$M->zz(...[],...[88,89,'r'=>90],...[91,'b'=>92,'c'=>93],d: 94));
t(fn()=>$o->$mm(...[95,96,'zz'=>97,'a'=>98],...[99,'b'=>100,'d'=>101],...gen(['b'=>102,'zz'=>103])));
t(fn()=>$cc::s(...[104],...[105,106,'a'=>107,'zz'=>108],...['b'=>109]));
t(fn()=>(new E(...[110]))->p);
t(fn()=>E::s(111,...['r'=>112]));
t(fn()=>(new E(...[113,114]))->p);
t(fn()=>$cc::s(...['r'=>115,'a'=>116],...['r'=>117],...gen(['b'=>118,'d'=>119])));
t(fn()=>$o->viaSelf(120,...[121,122],...[123]));
t(fn()=>(new $cc(124,...new ArrayIterator([125,126,'b'=>127]),...[128,129],...['d'=>130,'b'=>131],b: 132))->p);
t(fn()=>$o(...['r'=>133],...[134,'b'=>135],...[136]));
t(fn()=>(new E(137,138,...[139,'zz'=>140,'d'=>141],...['zz'=>142]))->p);
t(fn()=>$o->viaSelf(143,144,...['c'=>145]));
t(fn()=>$ff(...new ArrayIterator([146]),...new ArrayIterator([147,148]),...['zz'=>149]));
t(fn()=>$cc::$ss(150,...gen([151,'b'=>152,'d'=>153])));
t(fn()=>$M->$zz(154,...[155,'d'=>156],...gen([157,'a'=>158,'r'=>159]),...[]));
t(fn()=>(new D(160,161,...new ArrayIterator([]),...[]))->p);
t(fn()=>$fm(...[162,'a'=>163,'d'=>164]));
t(fn()=>$cc::s(165,166,...[167]));
t(fn()=>C::s(...gen(['d'=>168]),...[169,170,'d'=>171,'c'=>172]));
