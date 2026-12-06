<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,...$r){$this->p=['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$fs(...new ArrayIterator([10,11,'zz'=>12,'d'=>13]),...new ArrayIterator([14])));
t(fn()=>$cc::s(...gen([15,'zz'=>16,'b'=>17]),...[18,'b'=>19,'a'=>20],b: 21));
t(fn()=>$o->$mm(22,...[],...[23,'r'=>24,'zz'=>25],...[26,'zz'=>27,'d'=>28]));
t(fn()=>(new C(...[29,30],...new ArrayIterator([]),b: 31))->p);
t(fn()=>E::s(...[32,'zz'=>33,'c'=>34],...[35],...new ArrayIterator([36,'c'=>37,'r'=>38])));
t(fn()=>(new $cc(...[39],...[],...['r'=>40,'c'=>41]))->p);
t(fn()=>$cl(...gen([42,43]),...['b'=>44]));
t(fn()=>$M->zz(...['a'=>45]));
t(fn()=>(new D(...gen([46,'c'=>47]),...[48,49,'d'=>50,'a'=>51],...[52,'zz'=>53]))->p);
t(fn()=>$o->viaSelf(...['zz'=>54],zz: 55));
t(fn()=>M::zz(...['c'=>56,'a'=>57]));
t(fn()=>$cc::s(58,...[59,'zz'=>60],...[],a: 61));
t(fn()=>$fs(62,63,...[64,65,'a'=>66,'r'=>67],...[68,'d'=>69,'r'=>70],...gen([])));
t(fn()=>$M->$zz(...new ArrayIterator([71,72,'b'=>73,'d'=>74])));
t(fn()=>C::s(...gen([75,76,'c'=>77,'r'=>78]),...new ArrayIterator(['r'=>79]),...gen(['c'=>80])));
t(fn()=>$M->$zz(...new ArrayIterator([81,82,'zz'=>83]),...new ArrayIterator([84,'r'=>85]),...gen([86,'zz'=>87])));
t(fn()=>$cc::s(...['c'=>88]));
t(fn()=>M::zz(89,90,...[91],...[92,'r'=>93,'zz'=>94],zz: 95));
t(fn()=>[$o,'m'](...[96],...[97,'b'=>98],...[99,'b'=>100,'r'=>101]));
t(fn()=>$o->m(...new ArrayIterator([102,103]),...['c'=>104],...[]));
t(fn()=>$cl(...[105,106,'c'=>107],...gen([108,109,'c'=>110,'a'=>111]),...[]));
t(fn()=>$cl(112,...['c'=>113],...[114,'d'=>115,'r'=>116]));
t(fn()=>(new D(...[],...[],...[117,118]))->p);
t(fn()=>$fm(119,...[120,121],...gen([122,123,'a'=>124,'zz'=>125]),...[126,127,'r'=>128]));
t(fn()=>$M->$zz(...[129,130],...['c'=>131]));
t(fn()=>(new E(...[132,'b'=>133]))->p);
t(fn()=>(new C(...[],...[134],...new ArrayIterator(['a'=>135])))->p);
t(fn()=>$cl(...[136,137,'zz'=>138],...['a'=>139,'r'=>140],...[141,'r'=>142]));
t(fn()=>(new C(143,144,...[145,146,'d'=>147],...[148,149,'r'=>150]))->p);
t(fn()=>$fc(...[151,152,'zz'=>153]));
t(fn()=>(new D(154,155,...[156,157],...new ArrayIterator([158,159,'b'=>160,'zz'=>161])))->p);
t(fn()=>(new C(...[162,'d'=>163],...new ArrayIterator(['b'=>164])))->p);
t(fn()=>(new E(...new ArrayIterator(['a'=>165]),...new ArrayIterator([166,'d'=>167,'a'=>168]),...[169]))->p);
t(fn()=>$cc::$ss(...[170],...[171,172,'a'=>173]));
t(fn()=>$M->zz(174,...[],...new ArrayIterator([175,'a'=>176,'d'=>177]),...[178,'c'=>179,'r'=>180]));
t(fn()=>(new D(...[181,'r'=>182],...[183]))->p);
t(fn()=>$o->m(...['a'=>184],...[185,186],b: 187));
t(fn()=>(new D(...[188,189],...[190,191,'zz'=>192],d: 193))->p);
t(fn()=>'C::s'(...['zz'=>194]));
t(fn()=>(new C(...[],...[195]))->p);
