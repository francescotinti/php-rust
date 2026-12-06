<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,$b=2){$this->p=['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,$b=2){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,$b=2){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,$b=2){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,$b=2){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,$b=2){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$M->zz(...[10,11,'b'=>12,'r'=>13],...gen([14,15,"5"=>16]),...[17,18,'b'=>19],a: 20));
t(fn()=>$ff(...gen([21,22,'b'=>23]),...[24,25]));
t(fn()=>M::zz(...[26],...[27,'zz'=>28,"5"=>29]));
t(fn()=>$cc::$ss(...[30,'a'=>31],...[32,"\0"=>33,"5"=>34]));
t(fn()=>$M->$zz(...new ArrayIterator([35,"\0a"=>36]),...[37,38,'r'=>39],...['b'=>40]));
t(fn()=>$o(41,...["\0a"=>42],...[43],...gen([44,"a\0b"=>45])));
t(fn()=>(new D(46,...gen([47])))->p);
t(fn()=>[$o,'m'](...[48],...['b'=>49]));
t(fn()=>(new $cc(...[50,"a\0b"=>51],...gen([52,53,"\0a"=>54]),a: 55))->p);
t(fn()=>$fs(...[56,57]));
t(fn()=>(new $cc(...[58,59,"a\0b"=>60,"\0a"=>61],...new ArrayIterator([])))->p);
t(fn()=>C::s(...[62]));
t(fn()=>$cc::$ss(63,...['zz'=>64],...new ArrayIterator(['zz'=>65,"a\0b"=>66])));
t(fn()=>$cc::s(...[67,"5"=>68,'r'=>69]));
t(fn()=>$ff(70,...gen(["\0"=>71]),...[],...[72,'b'=>73]));
t(fn()=>M::zz(...[74,"\0"=>75,'a'=>76],...[],...new ArrayIterator(["\0a"=>77])));
t(fn()=>$o->m(...gen([78,"\0"=>79]),...new ArrayIterator([80]),r: 81));
t(fn()=>(new C(...[],...[82,83,'zz'=>84],...[85],r: 86))->p);
t(fn()=>$M->zz(...[87,88,"5"=>89,"\0a"=>90],...[91,92,"\0"=>93]));
t(fn()=>E::s(94,...gen([95,96,"\0"=>97,"\0a"=>98]),...[99,"5"=>100],...['r'=>101]));
t(fn()=>C::s(102,...[103,104,'r'=>105],...["5"=>106,"a\0b"=>107],...[108,'r'=>109]));
t(fn()=>$o->m(110,111,...[112,113,"\0"=>114],...gen([115,116])));
t(fn()=>(new C(...[117],...[118,119,'r'=>120,"5"=>121]))->p);
t(fn()=>$fs(...[122],...[123,"a\0b"=>124],...[125,'zz'=>126,"a\0b"=>127]));
t(fn()=>$fs(...gen([]),...gen([128]),...[129,130,'a'=>131,'r'=>132]));
t(fn()=>$o->$mm(...["\0a"=>133],...[134,135]));
t(fn()=>[$o,'m'](...[136,"a\0b"=>137,'b'=>138],...new ArrayIterator(["a\0b"=>139]),...gen(['a'=>140])));
t(fn()=>(new C(...new ArrayIterator([141,'a'=>142,"\0a"=>143]),...[]))->p);
t(fn()=>$o->m(...[144,145,'r'=>146],...[147,148,"\0a"=>149]));
t(fn()=>C::s(150,151,...new ArrayIterator([152,153,"\0"=>154,'r'=>155])));
t(fn()=>(new D(...["5"=>156,'a'=>157],...[158],...["5"=>159,'a'=>160],a: 161))->p);
t(fn()=>(new C(...[162,163],...new ArrayIterator([164,"\0a"=>165,'a'=>166])))->p);
t(fn()=>E::s(...[167,168,'r'=>169,"\0"=>170]));
t(fn()=>$ff(...["\0a"=>171],...[172,173],...gen([174,175,'a'=>176])));
t(fn()=>$cc::s(177,...[],zz: 178));
t(fn()=>'C::s'(179,180,...[181,182,"\0a"=>183],...gen([184]),...[185,186]));
t(fn()=>$M->zz(...gen([]),a: 187));
t(fn()=>$o->viaSelf(188,189,...[190,191]));
t(fn()=>'C::s'(...[192,193]));
t(fn()=>$fc(194,...[195],...new ArrayIterator(["5"=>196]),...gen([197,198,"\0a"=>199])));
