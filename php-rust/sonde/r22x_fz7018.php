<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,$b){$this->p=['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,$b){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$fs(...['zz'=>10],...[11],...gen([12,13])));
t(fn()=>(new C(...gen([14,'d'=>15]),...['c'=>16]))->p);
t(fn()=>$fc(...[17,18]));
t(fn()=>$cc::s(...new ArrayIterator(['c'=>19,'a'=>20]),...gen(['d'=>21,'c'=>22]),...[23,24,'d'=>25]));
t(fn()=>$M->zz(...[26,'d'=>27,'zz'=>28],...[29,30,'a'=>31],...[32,33,'a'=>34,'zz'=>35],b: 36));
t(fn()=>C::s(...[37,38,'d'=>39],...['a'=>40],...new ArrayIterator([41,42])));
t(fn()=>$cc::s(...['d'=>43]));
t(fn()=>$M->$zz(...[44]));
t(fn()=>[$o,'m'](...[45,46,'d'=>47],...gen([48,49,'a'=>50]),...['b'=>51,'d'=>52]));
t(fn()=>$o->viaSelf(...[]));
t(fn()=>M::zz(...[53,54,'d'=>55],...[56,'b'=>57],d: 58));
t(fn()=>[$o,'m'](59,60,...[61,62,'c'=>63]));
t(fn()=>'C::s'(...[64],...[65]));
t(fn()=>$M->zz(...[66,67,'c'=>68],...[69,'c'=>70,'r'=>71],...[72,73,'a'=>74,'b'=>75]));
t(fn()=>'C::s'(...new ArrayIterator([76,'b'=>77,'r'=>78]),...new ArrayIterator([]),...[79,'b'=>80,'d'=>81]));
t(fn()=>f(...['c'=>82],...[83,84]));
t(fn()=>C::s(...[85,86,'r'=>87],...['r'=>88],a: 89));
t(fn()=>$ff(...gen(['d'=>90,'r'=>91]),...new ArrayIterator([92,93]),...gen(['b'=>94,'d'=>95])));
t(fn()=>$cc::$ss(...[96,'r'=>97],...gen([98,99,'r'=>100]),...[101,'a'=>102]));
t(fn()=>$M->$zz(...gen(['a'=>103])));
t(fn()=>'C::s'(...gen([104,'a'=>105]),...['b'=>106],...[]));
t(fn()=>M::zz(107,108,...[109,110,'c'=>111,'r'=>112]));
t(fn()=>(new E(...['a'=>113,'b'=>114],...[115,'zz'=>116]))->p);
t(fn()=>C::s(...[117,'d'=>118],...[119]));
t(fn()=>$fm(...gen([120,'b'=>121]),...[122,'d'=>123],...[124,'a'=>125]));
t(fn()=>E::s(...new ArrayIterator(['r'=>126,'a'=>127])));
t(fn()=>(new $cc(...gen([128,'b'=>129])))->p);
t(fn()=>$cc::$ss(...['r'=>130,'a'=>131]));
t(fn()=>$cc::$ss(...[132,'a'=>133,'zz'=>134]));
t(fn()=>C::s(...gen([]),...gen([135,'zz'=>136,'a'=>137]),...[]));
t(fn()=>$fc(...[138,139],...[140,'a'=>141],...[142]));
t(fn()=>(new D(...new ArrayIterator(['c'=>143]),...['a'=>144],...[145,146,'b'=>147]))->p);
t(fn()=>M::zz(...[148,'b'=>149,'a'=>150]));
t(fn()=>$cl(151,152,...[153,154,'a'=>155,'b'=>156],...[157,'r'=>158,'b'=>159],...[160,161]));
t(fn()=>f(...[162,163,'zz'=>164],...[165,166,'zz'=>167,'a'=>168]));
t(fn()=>M::zz(...[169,'c'=>170,'a'=>171]));
t(fn()=>$ff(...[172,173,'a'=>174]));
t(fn()=>E::s(...gen([175]),...new ArrayIterator([176,177,'r'=>178,'a'=>179])));
t(fn()=>(new E(...[180,181,'d'=>182],...[183,184,'r'=>185],...[186,187,'d'=>188]))->p);
t(fn()=>(new D(...[189,190,'a'=>191],...gen([192,'c'=>193]),...['c'=>194],c: 195))->p);
