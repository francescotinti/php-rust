<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct(...$r){$this->p=['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m(...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$o(...gen(['zz'=>10]),...['a'=>11]));
t(fn()=>$M->$zz(...new ArrayIterator([12,13,'b'=>14,'a'=>15])));
t(fn()=>[$o,'m'](...[16,17],...[18,'b'=>19]));
t(fn()=>$o->$mm(...[],...[20,'c'=>21,'zz'=>22]));
t(fn()=>(new E(...[],...[23,24,'b'=>25,'r'=>26],...['r'=>27,'zz'=>28],r: 29))->p);
t(fn()=>$o->$mm(30,...[],...[31,'a'=>32,'zz'=>33],...[34,35,'a'=>36,'d'=>37]));
t(fn()=>$o->viaSelf(38,39,...new ArrayIterator([40]),...[41,'zz'=>42,'b'=>43]));
t(fn()=>C::s(44,...gen([45,46,'r'=>47]),...[48],...[]));
t(fn()=>$fc(49,...[50,'a'=>51]));
t(fn()=>E::s(52,53,...[54,55,'c'=>56],...[],...[57,58],b: 59));
t(fn()=>$cc::$ss(...[60,'b'=>61],...[62,63,'c'=>64,'a'=>65],...[66]));
t(fn()=>(new C(...new ArrayIterator([67,'a'=>68]),...[69,70,'r'=>71]))->p);
t(fn()=>$o->m(...['c'=>72],...[73,74,'zz'=>75],b: 76));
t(fn()=>$cl(...[77,'r'=>78],...gen([79,'b'=>80])));
t(fn()=>$cc::s(...[81,82,'r'=>83,'b'=>84],...[85,86,'c'=>87],...[88,'a'=>89]));
t(fn()=>f(...[90,'d'=>91],...['a'=>92],...[93,94],zz: 95));
t(fn()=>$fs(...gen(['r'=>96]),...[97,98,'zz'=>99],...new ArrayIterator([100,101,'zz'=>102])));
t(fn()=>$o(...new ArrayIterator([103,104,'r'=>105,'b'=>106]),...['a'=>107]));
t(fn()=>[$o,'m'](...[108,109,'b'=>110]));
t(fn()=>M::zz(111,...['r'=>112,'a'=>113],...[],zz: 114));
t(fn()=>(new D(...[115,'a'=>116],...[117,118,'b'=>119],...new ArrayIterator([120,'c'=>121])))->p);
t(fn()=>$cc::s(...[122,'a'=>123,'b'=>124],...gen(['c'=>125,'d'=>126])));
t(fn()=>$cc::$ss(127,128,...new ArrayIterator([]),...[129,'d'=>130]));
t(fn()=>'C::s'(...[131,132],...[133,'d'=>134,'a'=>135],...[136,'d'=>137,'b'=>138]));
t(fn()=>$cc::$ss(139,140,...new ArrayIterator([])));
t(fn()=>$cc::s(141,142,...['a'=>143,'r'=>144],...['c'=>145,'b'=>146]));
t(fn()=>$cc::s(...[147,148,'b'=>149,'zz'=>150],...new ArrayIterator(['c'=>151]),...[]));
t(fn()=>[$o,'m'](...gen([152,'d'=>153,'zz'=>154]),...new ArrayIterator([155,156,'a'=>157,'b'=>158]),...[159,'r'=>160]));
t(fn()=>f(161,...new ArrayIterator([162])));
t(fn()=>(new C(163,...[164,'a'=>165],...['c'=>166],d: 167))->p);
t(fn()=>C::s(...[168,169,'r'=>170],...new ArrayIterator(['zz'=>171]),...[172,'b'=>173,'a'=>174],d: 175));
t(fn()=>$fc(...[],...[176,177,'a'=>178]));
t(fn()=>$cl(179,...[180]));
t(fn()=>'C::s'(...[181,182,'b'=>183],...[184,185,'r'=>186]));
t(fn()=>$o->$mm(...[187,'r'=>188,'c'=>189]));
t(fn()=>f(...[190,191],...[192]));
t(fn()=>f(193,194,...[195,196],...['zz'=>197],...gen(['c'=>198])));
t(fn()=>(new D(...[199,200,'zz'=>201],a: 202))->p);
t(fn()=>$fs(203,204,...[205,206,'r'=>207],...gen(['zz'=>208]),...[209]));
t(fn()=>$o->$mm(210,211,...[212,'r'=>213,'a'=>214],...['a'=>215],...gen([216])));
