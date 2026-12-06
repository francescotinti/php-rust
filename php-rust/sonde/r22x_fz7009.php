<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,$b=2,$c=3,$d=4){$this->p=['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,$b=2,$c=3,$d=4){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>C::s(...[10,11]));
t(fn()=>$o->$mm(...['zz'=>12,'c'=>13]));
t(fn()=>$o->$mm(...[14,15]));
t(fn()=>(new D(...[16,17,'d'=>18,'zz'=>19]))->p);
t(fn()=>C::s(...['b'=>20]));
t(fn()=>[$o,'m'](21,22,...new ArrayIterator([23,'r'=>24,'a'=>25])));
t(fn()=>$cc::s(...[]));
t(fn()=>[$o,'m'](...[],...[26,'r'=>27,'a'=>28]));
t(fn()=>C::s(...gen(['r'=>29]),...[30,31,'zz'=>32,'r'=>33],...[34,35,'c'=>36],b: 37));
t(fn()=>(new E(...[38,'d'=>39],...[],...[40,41]))->p);
t(fn()=>$M->zz(...['b'=>42]));
t(fn()=>$o->viaSelf(...[43,44,'a'=>45,'d'=>46],...[47,48],r: 49));
t(fn()=>$o->$mm(...[50],...gen(['c'=>51,'d'=>52])));
t(fn()=>$o->m(...new ArrayIterator([53,54,'d'=>55,'c'=>56]),...[57],...[]));
t(fn()=>$cc::s(58,59,...[],...[],...[]));
t(fn()=>$M->$zz(...[],...gen([60,61]),...new ArrayIterator([62,63,'zz'=>64])));
t(fn()=>M::zz(...[],...gen([65,66,'r'=>67]),zz: 68));
t(fn()=>(new D(...[69]))->p);
t(fn()=>$o->m(...[70,'zz'=>71],b: 72));
t(fn()=>$o->$mm(...new ArrayIterator([73,'r'=>74])));
t(fn()=>$o->$mm(75,76,...[77,78],...new ArrayIterator([79]),...[80,'zz'=>81]));
t(fn()=>$fs(82,83,...new ArrayIterator([84,85]),...[86,87,'b'=>88],...[]));
t(fn()=>$cc::s(89,...new ArrayIterator([90,'c'=>91,'a'=>92]),...new ArrayIterator([93,94,'c'=>95])));
t(fn()=>$o->m(96,97,...[98,99]));
t(fn()=>$cc::s(100,...[101],...[102,103,'a'=>104],...[]));
t(fn()=>(new E(...[105,106,'b'=>107,'r'=>108],...[109,110],a: 111))->p);
t(fn()=>$o->m(...[112,'a'=>113],...gen([]),...['c'=>114,'b'=>115],b: 116));
t(fn()=>$fs(...[117,118],...[],...['r'=>119]));
t(fn()=>(new D(120,121,...gen(['c'=>122,'d'=>123])))->p);
t(fn()=>(new E(124,125,...['r'=>126]))->p);
t(fn()=>$M->zz(...[127,'b'=>128,'c'=>129],...[130,131]));
t(fn()=>(new C(...['b'=>132],...['r'=>133,'zz'=>134],d: 135))->p);
t(fn()=>E::s(...[136,137],...new ArrayIterator([]),...gen(['b'=>138,'a'=>139])));
t(fn()=>$cl(...new ArrayIterator([140,141,'d'=>142,'a'=>143])));
t(fn()=>$cc::s(...gen([144,'b'=>145])));
t(fn()=>[$o,'m'](...['b'=>146,'c'=>147],...[148,149,'b'=>150]));
t(fn()=>$o->m(...[151,152,'zz'=>153,'r'=>154]));
t(fn()=>$cl(...['c'=>155,'a'=>156],...new ArrayIterator([157])));
t(fn()=>(new D(158,159,...[],c: 160))->p);
t(fn()=>$fc(161,162,...[163,'a'=>164],...[165,'c'=>166],...new ArrayIterator([])));
