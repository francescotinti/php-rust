<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a,$b=2,$c=3){$this->p=['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a,$b=2,$c=3){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$cl(...[10,11],...[]));
t(fn()=>C::s(...['d'=>12],...['d'=>13,'c'=>14],...['r'=>15]));
t(fn()=>$fs(16,...new ArrayIterator([17]),...gen([]),...[18,19,'d'=>20,'r'=>21]));
t(fn()=>(new D(22,23,...[24,'b'=>25,'r'=>26]))->p);
t(fn()=>$M->$zz(27,28,...[29,'a'=>30,'zz'=>31]));
t(fn()=>$M->zz(...['d'=>32,'zz'=>33],...['c'=>34],...[]));
t(fn()=>$o->viaSelf(...[35,'c'=>36],...[37,38],...new ArrayIterator([39,'d'=>40])));
t(fn()=>(new $cc(...['zz'=>41,'d'=>42],d: 43))->p);
t(fn()=>$M->$zz(44,45,...['d'=>46],...gen([47]),...new ArrayIterator([48,49])));
t(fn()=>f(...[50,'b'=>51],...[52],...['d'=>53]));
t(fn()=>$o(...new ArrayIterator([54,'b'=>55]),...[56,'d'=>57,'zz'=>58],...new ArrayIterator([59,'a'=>60])));
t(fn()=>$fm(61,...new ArrayIterator(['a'=>62,'d'=>63])));
t(fn()=>$o->viaSelf(...[64,'b'=>65],...[],...[66,'d'=>67],zz: 68));
t(fn()=>(new C(69,...new ArrayIterator(['d'=>70]),...[71,72,'d'=>73,'a'=>74],...[75,76,'zz'=>77,'r'=>78]))->p);
t(fn()=>[$o,'m'](79,80,...[],...['d'=>81]));
t(fn()=>C::s(...new ArrayIterator([82,83,'d'=>84]),...[85,86,'c'=>87],...new ArrayIterator(['c'=>88]),zz: 89));
t(fn()=>$M->$zz(90,91,...[92,'a'=>93]));
t(fn()=>'C::s'(...[94,95],...['a'=>96],...['zz'=>97]));
t(fn()=>$o->viaSelf(...[98,'b'=>99,'d'=>100],...gen([101,'zz'=>102])));
t(fn()=>$o->$mm(...gen([103,104,'b'=>105,'r'=>106])));
t(fn()=>$M->$zz(...[107,108,'d'=>109],...[],...[]));
t(fn()=>$ff(...new ArrayIterator([110,111]),...['b'=>112,'d'=>113],...[]));
t(fn()=>$cc::$ss(...['c'=>114],...[115,'zz'=>116],...new ArrayIterator([117,'c'=>118,'d'=>119])));
t(fn()=>$cc::$ss(...[120],...gen(['b'=>121])));
t(fn()=>$o->m(...[122,123,'d'=>124,'b'=>125]));
t(fn()=>$ff(...[126,127],...[128,'a'=>129,'b'=>130],...[131,'zz'=>132,'a'=>133]));
t(fn()=>$fc(...[134,'r'=>135],...['c'=>136]));
t(fn()=>$M->zz(...[137]));
t(fn()=>$cc::$ss(...gen(['d'=>138])));
t(fn()=>$cl(...[139,140,'zz'=>141],...[142,143,'zz'=>144,'d'=>145],...[]));
t(fn()=>(new E(...[],...new ArrayIterator([]),...gen([146])))->p);
t(fn()=>E::s(...[147,148,'c'=>149],...new ArrayIterator(['d'=>150]),...gen([151,'a'=>152,'c'=>153])));
t(fn()=>C::s(...gen([154,'a'=>155,'c'=>156]),...[157,158,'d'=>159,'r'=>160],...gen([161])));
t(fn()=>E::s(...['b'=>162],...[],...[163,164]));
t(fn()=>$fm(...[165],...['c'=>166]));
t(fn()=>$ff(167,168,...[169,'d'=>170],...gen([171]),...[172,'r'=>173]));
t(fn()=>$fm(...gen([174,175,'a'=>176])));
t(fn()=>(new E(177,...[178,179],...gen([]),...new ArrayIterator([180,'r'=>181,'a'=>182])))->p);
t(fn()=>$o->viaSelf(...[183,184],...new ArrayIterator(['zz'=>185,'b'=>186]),d: 187));
t(fn()=>f(...[]));
