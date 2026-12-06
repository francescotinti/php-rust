<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,int ...$r){$this->p=['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,int ...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$o(...gen([10,11,'b'=>12]),...[13,14],...[15,16,'c'=>17]));
t(fn()=>$o->viaSelf(...[18,19],a: 20));
t(fn()=>(new E(...gen(['zz'=>21]),...gen([22,23])))->p);
t(fn()=>$o(...new ArrayIterator([24,'r'=>25,'b'=>26])));
t(fn()=>(new $cc(...new ArrayIterator([27]),a: 28))->p);
t(fn()=>$M->$zz(...['r'=>29,'b'=>30]));
t(fn()=>$fs(...[31,32,'b'=>33],...[34,35,'zz'=>36,'d'=>37]));
t(fn()=>(new $cc(...['b'=>38],...['a'=>39]))->p);
t(fn()=>f(...['a'=>40],...new ArrayIterator([41])));
t(fn()=>$fc(...new ArrayIterator(['zz'=>42])));
t(fn()=>C::s(...gen(['zz'=>43]),...new ArrayIterator([]),d: 44));
t(fn()=>$o->$mm(45,46,...[47,48],...[49,'d'=>50,'b'=>51]));
t(fn()=>$o->$mm(52,53,...[54,55,'c'=>56,'b'=>57]));
t(fn()=>(new D(58,59,...gen([60,'d'=>61]),...new ArrayIterator([62]),a: 63))->p);
t(fn()=>(new E(64,65,...[66,67]))->p);
t(fn()=>$fm(...[68,69]));
t(fn()=>f(...['r'=>70],...new ArrayIterator(['zz'=>71])));
t(fn()=>$fs(...gen([72,'a'=>73]),...[74,75,'b'=>76]));
t(fn()=>$o->m(77,...new ArrayIterator(['zz'=>78,'d'=>79]),...['zz'=>80]));
t(fn()=>$fm(81,82,...new ArrayIterator([83])));
t(fn()=>$o->$mm(...gen([]),...[84,85,'b'=>86,'a'=>87]));
t(fn()=>f(...new ArrayIterator([88,89,'d'=>90]),...['c'=>91],...[92,93,'d'=>94,'c'=>95]));
t(fn()=>$o->m(...[96,97,'d'=>98],d: 99));
t(fn()=>E::s(100,101,...['zz'=>102],...[],...new ArrayIterator([103,104])));
t(fn()=>C::s(...[],...new ArrayIterator([105,106,'a'=>107])));
t(fn()=>M::zz(108,...new ArrayIterator([109,'d'=>110]),...[111],b: 112));
t(fn()=>(new C(...new ArrayIterator([113]),r: 114))->p);
t(fn()=>E::s(115,...new ArrayIterator(['r'=>116,'a'=>117]),...[118],...[]));
t(fn()=>$cl(...['b'=>119,'r'=>120]));
t(fn()=>$M->$zz(...[121,122,'d'=>123,'r'=>124],...[125,126,'r'=>127],...['b'=>128]));
t(fn()=>$cl(129,130,...new ArrayIterator([131,132,'zz'=>133]),...new ArrayIterator([134,135,'d'=>136]),...new ArrayIterator([137,138,'b'=>139])));
t(fn()=>$o->m(140,141,...gen([142,143,'zz'=>144,'a'=>145])));
t(fn()=>E::s(...[],...[146,147],...[148,149]));
t(fn()=>$o->viaSelf(...[150,'d'=>151]));
t(fn()=>$cc::s(...['a'=>152],...['b'=>153,'zz'=>154],...[155,'b'=>156,'zz'=>157],r: 158));
t(fn()=>M::zz(159,...new ArrayIterator([160,161,'d'=>162,'c'=>163]),...gen([164,'c'=>165,'b'=>166])));
t(fn()=>(new C(...gen([]),...[167,168,'r'=>169,'d'=>170],...[171]))->p);
t(fn()=>$fs(...[172,'b'=>173]));
t(fn()=>'C::s'(...new ArrayIterator(['r'=>174]),...[175,'d'=>176,'b'=>177]));
t(fn()=>$cc::s(...gen([178,'c'=>179]),...gen([]),...new ArrayIterator([])));
