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
t(fn()=>$fc(...[10,11,'b'=>12],...[13,'zz'=>14]));
t(fn()=>$fs(...new ArrayIterator([15,16,'zz'=>17,'b'=>18])));
t(fn()=>$o->viaSelf(19,...[20,21,'r'=>22],...[23,24,'c'=>25]));
t(fn()=>$M->$zz(...[26,27,'b'=>28],...gen([29,'c'=>30]),...[31,'b'=>32,'d'=>33]));
t(fn()=>$M->zz(34,35,...[36,37,'c'=>38,'d'=>39],...[]));
t(fn()=>$M->$zz(...gen(['zz'=>40,'r'=>41])));
t(fn()=>(new $cc(...[42],...[43,'a'=>44],r: 45))->p);
t(fn()=>$ff(...gen(['b'=>46])));
t(fn()=>$cc::s(...['c'=>47,'zz'=>48],r: 49));
t(fn()=>M::zz(50,...[51,52]));
t(fn()=>f(...gen([53]),...[54,55,'r'=>56],c: 57));
t(fn()=>$cl(...['c'=>58]));
t(fn()=>$M->zz(...new ArrayIterator([59,60,'zz'=>61,'a'=>62])));
t(fn()=>$cc::$ss(...['zz'=>63],...new ArrayIterator([64,65,'d'=>66,'a'=>67]),...[68,69]));
t(fn()=>M::zz(...[70]));
t(fn()=>(new E(71,72,...gen([73,74]),b: 75))->p);
t(fn()=>$fm(...['r'=>76]));
t(fn()=>$M->zz(77,...[78,79,'b'=>80,'d'=>81],...['a'=>82]));
t(fn()=>$o->viaSelf(83,...[84,'d'=>85],...[86,87,'a'=>88,'b'=>89]));
t(fn()=>$cc::s(90,91,...[92,93],...gen(['a'=>94]),...[95,96,'c'=>97]));
t(fn()=>(new D(...gen([98,99]),...['c'=>100],...[101,102,'b'=>103]))->p);
t(fn()=>$o(...[104,105,'d'=>106,'c'=>107],...gen([108,109])));
t(fn()=>M::zz(...[110]));
t(fn()=>E::s(...['r'=>111],...[112,'d'=>113,'b'=>114]));
t(fn()=>M::zz(...['b'=>115,'c'=>116]));
t(fn()=>$cl(...[117,'r'=>118,'d'=>119]));
t(fn()=>(new E(...gen([120,'zz'=>121,'r'=>122]),r: 123))->p);
t(fn()=>(new D(124,125,...gen(['r'=>126]),...gen([]),...[127,'a'=>128,'b'=>129]))->p);
t(fn()=>$fs(...gen([130]),...gen([131,'c'=>132])));
t(fn()=>$o->viaSelf(...[133,134,'a'=>135,'zz'=>136],...[137,'zz'=>138,'r'=>139],...new ArrayIterator(['b'=>140,'a'=>141])));
t(fn()=>$fc(...[142,143,'a'=>144],...[145],...['c'=>146]));
t(fn()=>$fc(...new ArrayIterator([]),...[147,148,'b'=>149,'zz'=>150]));
t(fn()=>C::s(...[],...[151],...[152,153,'c'=>154]));
t(fn()=>$fc(...[155]));
t(fn()=>$o->$mm(156,157,...new ArrayIterator([158,'b'=>159,'c'=>160]),...[161,162,'a'=>163],...[164,165,'c'=>166]));
t(fn()=>(new D(...[167,'b'=>168,'zz'=>169],...[170,'b'=>171,'zz'=>172]))->p);
t(fn()=>$o->m(...[],...new ArrayIterator([173,174,'a'=>175,'zz'=>176]),...new ArrayIterator([177,178])));
t(fn()=>$fc(...new ArrayIterator([179,180])));
t(fn()=>$cc::s(...[],...[]));
t(fn()=>[$o,'m'](...gen([]),...gen(['r'=>181])));
