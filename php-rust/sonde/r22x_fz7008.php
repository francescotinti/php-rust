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
t(fn()=>M::zz(...new ArrayIterator([]),...[10],...[11]));
t(fn()=>M::zz(12,...['d'=>13,'b'=>14],...gen([15,16,'r'=>17]),...[18],b: 19));
t(fn()=>$cc::$ss(20,...[21,22],...[23,24],...[25,'a'=>26]));
t(fn()=>$o->$mm(...gen([27,28,'d'=>29])));
t(fn()=>M::zz(30,31,...[32,'a'=>33,'r'=>34],...[],...new ArrayIterator([])));
t(fn()=>$cl(35,...[36,'zz'=>37,'a'=>38],...[39,'c'=>40]));
t(fn()=>M::zz(41,...[42,'b'=>43,'d'=>44],...[45,'r'=>46]));
t(fn()=>M::zz(47,...[]));
t(fn()=>$cc::s(...['zz'=>48],...new ArrayIterator([49]),...[]));
t(fn()=>M::zz(...[50,'b'=>51],b: 52));
t(fn()=>[$o,'m'](53,54,...[55,56,'r'=>57],...[],...[58,59,'r'=>60,'c'=>61]));
t(fn()=>f(...gen([62,63]),d: 64));
t(fn()=>[$o,'m'](...['zz'=>65],...[66,67,'r'=>68,'d'=>69]));
t(fn()=>$M->$zz(...[70,71,'a'=>72],...[73,74,'c'=>75],...[76]));
t(fn()=>[$o,'m'](...[77,78]));
t(fn()=>$cl(...[79],...[80,81,'r'=>82]));
t(fn()=>$o->m(83,...[84,'b'=>85]));
t(fn()=>$o->m(86,...gen([])));
t(fn()=>(new $cc(...new ArrayIterator([87]),...gen(['c'=>88,'b'=>89])))->p);
t(fn()=>$M->zz(...gen([]),...[90,91,'c'=>92],...[93,94,'b'=>95,'r'=>96]));
t(fn()=>$o(...new ArrayIterator([97,98,'r'=>99]),...['r'=>100,'c'=>101],...[102,103,'r'=>104]));
t(fn()=>E::s(...new ArrayIterator([105,'c'=>106]),...gen(['a'=>107]),...[108,'zz'=>109,'c'=>110]));
t(fn()=>(new $cc(...new ArrayIterator([111,112,'d'=>113,'c'=>114]),...[115,'c'=>116],...[117,118]))->p);
t(fn()=>$o(...['r'=>119,'d'=>120],...[]));
t(fn()=>$o->$mm(121,...['zz'=>122]));
t(fn()=>$M->zz(...['zz'=>123,'a'=>124],...[125,'b'=>126],...gen(['r'=>127,'zz'=>128])));
t(fn()=>$o->$mm(...[]));
t(fn()=>$cl(129,...gen([130,131])));
t(fn()=>C::s(...new ArrayIterator([132,'c'=>133,'a'=>134]),...gen([]),...[135,136]));
t(fn()=>(new D(137,...[138,'c'=>139],...gen([140,141,'r'=>142,'zz'=>143])))->p);
t(fn()=>$ff(144,145,...new ArrayIterator(['c'=>146,'zz'=>147])));
t(fn()=>$cl(...[148,149,'c'=>150],...['d'=>151],...[152,'a'=>153]));
t(fn()=>M::zz(...[154,155,'r'=>156,'b'=>157],...['c'=>158],...new ArrayIterator([159]),d: 160));
t(fn()=>$o->$mm(161,162,...[],...[163,'r'=>164]));
t(fn()=>$cc::$ss(...[165,166]));
t(fn()=>'C::s'(...[],...gen(['d'=>167,'b'=>168]),...[169]));
t(fn()=>$fm(...[170,171,'a'=>172,'r'=>173],...[]));
t(fn()=>M::zz(...['zz'=>174,'a'=>175]));
t(fn()=>(new D(...[176],...new ArrayIterator([177,178,'b'=>179]),...[180,181]))->p);
t(fn()=>$fc(182,...['zz'=>183],...new ArrayIterator(['a'=>184])));
