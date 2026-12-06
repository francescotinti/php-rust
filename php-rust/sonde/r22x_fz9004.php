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
t(fn()=>$fs(...[10,11,'b'=>12,'a'=>13],...gen([14,15,'r'=>16,'b'=>17]),...new ArrayIterator([])));
t(fn()=>$fs(...[18,19]));
t(fn()=>$o->$mm(20,21,...[]));
t(fn()=>$M->$zz(...[22,23]));
t(fn()=>$o->m(24,...[25,"5"=>26,'zz'=>27],...new ArrayIterator(['b'=>28,"a\0b"=>29])));
t(fn()=>[$o,'m'](...new ArrayIterator([])));
t(fn()=>$fc(...[30,31,'r'=>32],...[]));
t(fn()=>f(...new ArrayIterator([33]),...new ArrayIterator([34,"\0a"=>35,"5"=>36])));
t(fn()=>C::s(...[37,38,'b'=>39,"a\0b"=>40]));
t(fn()=>$fc(...gen([41,42,"\0"=>43]),...new ArrayIterator([44,45]),...gen(["\0a"=>46,'a'=>47])));
t(fn()=>$cc::$ss(...new ArrayIterator([48,49,"a\0b"=>50])));
t(fn()=>$fs(...["\0a"=>51,'r'=>52],...new ArrayIterator([53,54,'a'=>55])));
t(fn()=>M::zz(56,...[57,58],...new ArrayIterator([59])));
t(fn()=>M::zz(...gen([60,'b'=>61,"5"=>62])));
t(fn()=>M::zz(63,64,...gen(["a\0b"=>65]),...["a\0b"=>66,'r'=>67],a: 68));
t(fn()=>$o->$mm(...[69,'a'=>70,'b'=>71],...new ArrayIterator([72,"a\0b"=>73]),...['b'=>74]));
t(fn()=>$fs(75,76,...['r'=>77]));
t(fn()=>$fs(...[78],...[79,80]));
t(fn()=>$fs(81,82,...[83],...[84,"a\0b"=>85,'b'=>86]));
t(fn()=>$cl(87,...gen([]),...[],...gen([88,89,"5"=>90])));
t(fn()=>$o->$mm(...new ArrayIterator(['b'=>91,"5"=>92]),...[93]));
t(fn()=>$o(...[94,95,'a'=>96]));
t(fn()=>$o->m(...gen([97,98,'r'=>99,"\0a"=>100])));
t(fn()=>(new D(...new ArrayIterator(["a\0b"=>101]),...[],...gen(['r'=>102])))->p);
t(fn()=>$M->zz(...["\0"=>103],...gen(["5"=>104])));
t(fn()=>f(...gen([105]),...[106,107,"\0"=>108,'b'=>109],b: 110));
t(fn()=>M::zz(...[],...[111],a: 112));
t(fn()=>$cc::$ss(...[113,114,'zz'=>115,'a'=>116],...[117],...[118,119]));
t(fn()=>$o->m(...new ArrayIterator([120,'b'=>121]),...[122,"a\0b"=>123]));
t(fn()=>$ff(...['zz'=>124,"a\0b"=>125]));
t(fn()=>$cc::s(...new ArrayIterator(['a'=>126]),...[],...[127,128,'zz'=>129,'r'=>130]));
t(fn()=>(new D(131,...[132,'zz'=>133,"a\0b"=>134]))->p);
t(fn()=>E::s(...[135,"a\0b"=>136,'r'=>137],...[],...["5"=>138]));
t(fn()=>$fc(...new ArrayIterator([139,"5"=>140]),...[141,142,"a\0b"=>143]));
t(fn()=>E::s(...new ArrayIterator([144,145,"\0"=>146]),...new ArrayIterator([147,"a\0b"=>148,"5"=>149]),r: 150));
t(fn()=>$o->$mm(151,152,...new ArrayIterator(['a'=>153]),...[154,"\0"=>155],...[156,'b'=>157]));
t(fn()=>$ff(158,...gen(["\0"=>159,"\0a"=>160]),...['b'=>161,'zz'=>162]));
t(fn()=>$cc::s(...[163,164,"a\0b"=>165],...[166,"\0a"=>167],...["\0"=>168]));
t(fn()=>$ff(169,170,...gen(["\0"=>171,"5"=>172])));
t(fn()=>(new D(173,174,...[175,176],...[177,178,'r'=>179]))->p);
