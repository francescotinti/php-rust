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
t(fn()=>$fc(...[10,'b'=>11,'zz'=>12],...[13,'d'=>14]));
t(fn()=>(new D(...[],...[15,16,'zz'=>17,'d'=>18]))->p);
t(fn()=>(new D(19,20,...new ArrayIterator(['r'=>21]),...[22,'zz'=>23],...[24]))->p);
t(fn()=>$M->$zz(...[25,26]));
t(fn()=>$fm(...[27,'a'=>28]));
t(fn()=>E::s(29,...[30,'r'=>31]));
t(fn()=>(new E(32,...new ArrayIterator([33]),...[34,'c'=>35],...[]))->p);
t(fn()=>M::zz(36,...new ArrayIterator([37,'zz'=>38])));
t(fn()=>$fs(39,...[40,'zz'=>41],...gen([42,43]),...[44,45,'c'=>46,'zz'=>47]));
t(fn()=>[$o,'m'](...[48,'zz'=>49,'r'=>50],...new ArrayIterator(['d'=>51])));
t(fn()=>(new $cc(52,...gen([53,54]),...[55],c: 56))->p);
t(fn()=>$cc::s(57,...new ArrayIterator([58,59,'r'=>60,'b'=>61]),...['zz'=>62,'r'=>63]));
t(fn()=>(new C(...new ArrayIterator([64,65]),...[66,67,'c'=>68],...gen([69,'zz'=>70,'b'=>71]),d: 72))->p);
t(fn()=>$cc::$ss(...[73,74,'a'=>75],...new ArrayIterator([])));
t(fn()=>[$o,'m'](76,77,...new ArrayIterator([78,79,'a'=>80])));
t(fn()=>f(...['zz'=>81,'r'=>82],...[]));
t(fn()=>M::zz(...[83,84],...[85,86,'d'=>87,'zz'=>88],...['b'=>89]));
t(fn()=>$o->$mm(...['c'=>90],...[91]));
t(fn()=>$cc::s(92,...new ArrayIterator([93,94])));
t(fn()=>(new E(95,...[96,'r'=>97],d: 98))->p);
t(fn()=>$cc::$ss(...[99,100],...[101,102,'c'=>103],...[104,105,'d'=>106,'c'=>107]));
t(fn()=>[$o,'m'](108,...[109],...['d'=>110,'r'=>111]));
t(fn()=>$fc(...['a'=>112,'d'=>113],...[114,115,'zz'=>116],...gen([117])));
t(fn()=>$o->$mm(118,...new ArrayIterator([119]),...gen([120,121])));
t(fn()=>$fm(...[122,123,'zz'=>124]));
t(fn()=>$cl(...['b'=>125]));
t(fn()=>$cc::$ss(...[126,127,'zz'=>128],...gen([129,130])));
t(fn()=>$o->$mm(131,...[132,133,'b'=>134,'c'=>135]));
t(fn()=>$o->m(...[]));
t(fn()=>f(136,...gen([137,'a'=>138,'r'=>139]),...[],...new ArrayIterator([])));
t(fn()=>'C::s'(...[140,141],...gen(['r'=>142,'c'=>143]),...[]));
t(fn()=>$o->m(...['b'=>144]));
t(fn()=>$o->m(...['a'=>145]));
t(fn()=>$fc(...[146,147],...new ArrayIterator([148,'b'=>149])));
t(fn()=>[$o,'m'](...new ArrayIterator([150,151,'c'=>152]),...new ArrayIterator([153]),...[154,155,'r'=>156,'zz'=>157]));
t(fn()=>$M->$zz(...[]));
t(fn()=>(new C(...[],...new ArrayIterator([]),...new ArrayIterator([158,159,'b'=>160,'r'=>161]),r: 162))->p);
t(fn()=>$o->viaSelf(...gen([163,164])));
t(fn()=>$fs(...gen([165,166,'r'=>167,'d'=>168]),...[169,170]));
t(fn()=>$o->m(171,172,...[],...[173,174]));
