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
t(fn()=>E::s(...new ArrayIterator([10])));
t(fn()=>$M->zz(...[11,12,"\0"=>13],...gen([]),a: 14));
t(fn()=>$o->viaSelf(15,16,...new ArrayIterator([17,18,'b'=>19,'r'=>20]),...[],...[21,22,"\0a"=>23],b: 24));
t(fn()=>M::zz(...[25],...new ArrayIterator([26,27,'b'=>28]),...new ArrayIterator([29,'a'=>30]),a: 31));
t(fn()=>$M->zz(...[32,33],...["\0a"=>34],...['r'=>35]));
t(fn()=>C::s(...[],...[36,37,"\0"=>38]));
t(fn()=>$M->zz(...gen([]),...['zz'=>39],...[40]));
t(fn()=>$o->$mm(...['r'=>41],...['a'=>42],...gen([43,44,"\0a"=>45,'a'=>46])));
t(fn()=>C::s(47,48,...[49,50,'a'=>51,'zz'=>52],...[53],...[54]));
t(fn()=>$o->m(55,...new ArrayIterator([])));
t(fn()=>$o->$mm(...[56,57],...new ArrayIterator(['b'=>58,"\0"=>59])));
t(fn()=>C::s(...[60],r: 61));
t(fn()=>f(...new ArrayIterator([62,63,"\0a"=>64,"\0"=>65]),...['r'=>66],...["\0a"=>67]));
t(fn()=>$cc::s(...['r'=>68],...gen(["a\0b"=>69])));
t(fn()=>$o->m(...[70,71,"5"=>72],...gen([73,74,"\0a"=>75])));
t(fn()=>$o->viaSelf(...gen([76,77]),b: 78));
t(fn()=>$M->zz(79,80,...["\0a"=>81,'b'=>82],...[],...[]));
t(fn()=>$M->$zz(...[83,84,"\0a"=>85,'b'=>86]));
t(fn()=>$o->$mm(...['a'=>87],...[88,89,"\0"=>90],...[91,'zz'=>92]));
t(fn()=>$cl(...gen([93,'a'=>94])));
t(fn()=>$ff(...new ArrayIterator([95,'a'=>96,'zz'=>97])));
t(fn()=>$cl(...new ArrayIterator([98,"\0"=>99,'zz'=>100]),...new ArrayIterator([101,102]),...[103]));
t(fn()=>$o(...gen([104,'r'=>105]),...[106,"\0"=>107,"5"=>108],...gen(['r'=>109,'a'=>110])));
t(fn()=>$cl(...gen(["5"=>111]),...[112,113,"\0a"=>114],...[115]));
t(fn()=>$o->$mm(...gen([116,"\0"=>117,"\0a"=>118]),...[119,120,'a'=>121,"a\0b"=>122],...[123,124]));
t(fn()=>'C::s'(...gen([125,'b'=>126]),...[127,'zz'=>128,'a'=>129]));
t(fn()=>$ff(...[130,131,'a'=>132]));
t(fn()=>'C::s'(...new ArrayIterator([133,'zz'=>134,'r'=>135])));
t(fn()=>(new D(...['a'=>136],...new ArrayIterator(["a\0b"=>137,'b'=>138]),...[139,"a\0b"=>140]))->p);
t(fn()=>(new D(141,...[]))->p);
t(fn()=>$cc::$ss(...[142,143,"\0"=>144,"a\0b"=>145],...[146,147,'b'=>148],...[149,"a\0b"=>150]));
t(fn()=>$fs(...new ArrayIterator([151,152,"\0a"=>153,'a'=>154]),...gen([155,156,'b'=>157])));
t(fn()=>(new C(...gen([158,"\0"=>159,'a'=>160]),...["\0"=>161]))->p);
t(fn()=>$cc::$ss(...[162,163],...[164,'zz'=>165]));
t(fn()=>$cc::s(...['r'=>166,"5"=>167],...[168,169,'r'=>170],r: 171));
t(fn()=>$cl(172,...[173,174],...[175,'zz'=>176],...gen(['zz'=>177])));
t(fn()=>M::zz(...["\0"=>178,'a'=>179],...[180,"5"=>181],...new ArrayIterator([182])));
t(fn()=>$fc(...[183,"\0"=>184,'r'=>185],...[186,187,"\0a"=>188]));
t(fn()=>$fc(...[189]));
t(fn()=>$M->$zz(190,...['zz'=>191,'r'=>192],...[193,"5"=>194,'r'=>195],...new ArrayIterator([])));
