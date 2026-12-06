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
t(fn()=>$fs(...[10,'d'=>11]));
t(fn()=>'C::s'(12,13,...[14,15],...[16,'zz'=>17,'d'=>18],...[19,'d'=>20,'zz'=>21]));
t(fn()=>$o->viaSelf(22,23,...[24,'zz'=>25]));
t(fn()=>$o->$mm(26,27,...[28,29,'a'=>30]));
t(fn()=>$M->$zz(31,32,...[33,34,'d'=>35],...[],...new ArrayIterator([36,37,'a'=>38])));
t(fn()=>$o->m(...new ArrayIterator([39]),...['b'=>40],...[41]));
t(fn()=>(new D(...[42,43,'d'=>44],...gen([45,'a'=>46,'zz'=>47]),...['r'=>48,'a'=>49]))->p);
t(fn()=>$cl(50,51,...gen([52]),...['d'=>53],...[54,55,'c'=>56]));
t(fn()=>$cc::$ss(...new ArrayIterator([57,58,'r'=>59,'d'=>60])));
t(fn()=>(new C(61,...['d'=>62,'b'=>63],zz: 64))->p);
t(fn()=>$ff(...[65,66],...[67,'zz'=>68,'a'=>69]));
t(fn()=>f(70,...['d'=>71],d: 72));
t(fn()=>$fs(...[73,74,'c'=>75]));
t(fn()=>$o(76,...[],...new ArrayIterator([77,'a'=>78,'c'=>79]),...[80,81,'d'=>82,'zz'=>83]));
t(fn()=>$cl(84,...[85,'a'=>86]));
t(fn()=>$o->m(87,88,...[89,90],...gen(['d'=>91])));
t(fn()=>$fs(...new ArrayIterator([92,93,'zz'=>94,'b'=>95]),...[96,'r'=>97,'c'=>98],...gen([99,100,'b'=>101])));
t(fn()=>$fc(102,103,...gen([]),...gen([104,105])));
t(fn()=>$o->$mm(...[106,'c'=>107,'b'=>108],...gen([]),...['b'=>109,'c'=>110]));
t(fn()=>$M->zz(...[111],...['b'=>112],zz: 113));
t(fn()=>$o->viaSelf(...[114],...[115,'b'=>116],...[117]));
t(fn()=>$o->viaSelf(...[118],zz: 119));
t(fn()=>$M->zz(...[120,121,'d'=>122,'b'=>123],r: 124));
t(fn()=>$M->zz(...[125,'d'=>126],...['c'=>127],...[128,129,'a'=>130]));
t(fn()=>E::s(131,...[132,133,'zz'=>134],...new ArrayIterator([135,'c'=>136]),...[137,138,'r'=>139],b: 140));
t(fn()=>[$o,'m'](...[141,142,'r'=>143],...[]));
t(fn()=>$cc::s(...[144,145,'d'=>146,'c'=>147],...['r'=>148]));
t(fn()=>f(...new ArrayIterator([]),...['c'=>149],c: 150));
t(fn()=>f(...gen([151]),...['c'=>152],...[153,'c'=>154,'b'=>155]));
t(fn()=>$o(156,...[157,'zz'=>158,'d'=>159],...[160,161,'c'=>162],...gen([163,'zz'=>164])));
t(fn()=>f(165,...[],...gen(['c'=>166,'d'=>167]),...gen([168,169])));
t(fn()=>$ff(...gen([]),...[170,'b'=>171]));
t(fn()=>$M->$zz(...[172,173],...[174,175],...[176,177,'c'=>178,'a'=>179]));
t(fn()=>$cc::$ss(...new ArrayIterator([])));
t(fn()=>$ff(180,...[181,'r'=>182],...['d'=>183],...new ArrayIterator([184,'zz'=>185])));
t(fn()=>$o->$mm(186,...[],...[187,188,'c'=>189,'d'=>190]));
t(fn()=>C::s(...gen([191,'c'=>192,'a'=>193]),...[194]));
t(fn()=>(new C(195,196,...[197,198]))->p);
t(fn()=>(new $cc(...[199],...gen([200])))->p);
t(fn()=>$o->viaSelf(...['b'=>201],...[],...gen([])));
