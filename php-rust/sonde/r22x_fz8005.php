<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a,$b,...$r){$this->p=['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a,$b,...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$o->$mm(...gen([10,11,'c'=>12,'a'=>13]),...[14,'c'=>15,'d'=>16]));
t(fn()=>$o->viaSelf(17,18,...[19,20,'zz'=>21,'b'=>22],...gen([23,24,'b'=>25])));
t(fn()=>(new $cc(26,...new ArrayIterator(['r'=>27,'zz'=>28]),...['b'=>29],...[30,'zz'=>31,'a'=>32],d: 33))->p);
t(fn()=>$o->viaSelf(...[34,35,'a'=>36],...[37,'d'=>38,'zz'=>39],...[40,'c'=>41,'b'=>42]));
t(fn()=>$cc::$ss(...[43,'d'=>44],...new ArrayIterator([45,46])));
t(fn()=>M::zz(47,...[48,49,'d'=>50],...[]));
t(fn()=>E::s(...[51,'r'=>52],...new ArrayIterator([53,'zz'=>54]),zz: 55));
t(fn()=>$cc::$ss(...[],...[]));
t(fn()=>$o->m(...[56],...new ArrayIterator([57,'zz'=>58])));
t(fn()=>(new $cc(59,60,...[],...new ArrayIterator([61,'d'=>62,'a'=>63]),...new ArrayIterator([]),r: 64))->p);
t(fn()=>$fc(65,...[66,67]));
t(fn()=>$cc::$ss(...['r'=>68],...[69,70]));
t(fn()=>M::zz(71,...['a'=>72,'r'=>73],b: 74));
t(fn()=>C::s(...['zz'=>75],...['d'=>76,'a'=>77]));
t(fn()=>(new D(...[78]))->p);
t(fn()=>(new E(...[79,'b'=>80,'a'=>81],...new ArrayIterator(['c'=>82])))->p);
t(fn()=>(new D(...[83,'c'=>84,'zz'=>85],...[86,87,'c'=>88],...new ArrayIterator([]),zz: 89))->p);
t(fn()=>(new C(...[90],...gen([91,92]),...[93,94,'d'=>95,'zz'=>96]))->p);
t(fn()=>f(97,98,...gen(['r'=>99,'a'=>100]),...[101,'d'=>102,'b'=>103],...[]));
t(fn()=>E::s(104,...['zz'=>105,'c'=>106],...[107,108,'zz'=>109]));
t(fn()=>$o->m(...[]));
t(fn()=>$ff(...['d'=>110],...[111,'d'=>112,'a'=>113]));
t(fn()=>'C::s'(...gen([114,115]),...new ArrayIterator(['b'=>116,'d'=>117]),...[118,119]));
t(fn()=>M::zz(120,...['d'=>121,'a'=>122]));
t(fn()=>$fs(123,124,...[125,'b'=>126]));
t(fn()=>E::s(...['d'=>127,'a'=>128],...['c'=>129,'d'=>130],...gen([131,132,'c'=>133]),a: 134));
t(fn()=>$M->$zz(135,136,...['r'=>137,'c'=>138],...[139,140,'c'=>141]));
t(fn()=>'C::s'(...[142,'zz'=>143],...new ArrayIterator([144,145,'b'=>146,'zz'=>147])));
t(fn()=>$cc::s(...['r'=>148,'zz'=>149]));
t(fn()=>(new E(...[150,151,'zz'=>152]))->p);
t(fn()=>'C::s'(...new ArrayIterator(['r'=>153]),...new ArrayIterator([154,155])));
t(fn()=>$o->viaSelf(...[156,157,'a'=>158],b: 159));
t(fn()=>$o->viaSelf(160,161,...[162,'d'=>163,'b'=>164],...['a'=>165],...[166,'r'=>167,'a'=>168],zz: 169));
t(fn()=>$fs(...new ArrayIterator([170,'d'=>171]),...['d'=>172]));
t(fn()=>$fs(...['r'=>173],...new ArrayIterator([174,175,'zz'=>176]),...['a'=>177]));
t(fn()=>$M->zz(...new ArrayIterator(['r'=>178]),...new ArrayIterator([179,180,'zz'=>181,'r'=>182])));
t(fn()=>[$o,'m'](...[183,184,'zz'=>185,'r'=>186],...new ArrayIterator([187]),...['d'=>188,'r'=>189]));
t(fn()=>$o->m(190,191,...[192,193],...[194,195],b: 196));
t(fn()=>$ff(...new ArrayIterator([197,'c'=>198]),...[199,'a'=>200,'zz'=>201],...[202,203,'r'=>204]));
t(fn()=>$cc::$ss(...[205,'b'=>206,'c'=>207]));
