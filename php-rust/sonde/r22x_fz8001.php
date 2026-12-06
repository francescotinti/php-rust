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
t(fn()=>$cl(...['r'=>10,'a'=>11],...new ArrayIterator([12,13,'b'=>14,'a'=>15]),...gen([16,'d'=>17])));
t(fn()=>$o->viaSelf(...new ArrayIterator([18,19,'r'=>20,'d'=>21]),...[],b: 22));
t(fn()=>(new $cc(...[23,24],a: 25))->p);
t(fn()=>'C::s'(...gen([26,27]),...[28,29],...new ArrayIterator([30,'zz'=>31])));
t(fn()=>C::s(...gen([32,33])));
t(fn()=>C::s(...[34,35,'c'=>36],...gen([37,38,'zz'=>39]),...new ArrayIterator([])));
t(fn()=>(new $cc(...[40,'c'=>41,'zz'=>42],r: 43))->p);
t(fn()=>$o->m(...[44,45,'c'=>46,'r'=>47]));
t(fn()=>f(48,...['c'=>49],...gen([]),...gen(['a'=>50])));
t(fn()=>f(...[51,'a'=>52],...[53],...[54]));
t(fn()=>E::s(...gen(['b'=>55,'d'=>56]),...[]));
t(fn()=>E::s(57,58,...gen([59,60,'d'=>61]),...[]));
t(fn()=>$ff(...['c'=>62],...[63,'b'=>64]));
t(fn()=>$cl(...new ArrayIterator([65,66,'r'=>67,'b'=>68]),...new ArrayIterator([69]),...[70]));
t(fn()=>$fm(...[71],...[72,73,'r'=>74],...[75,76,'a'=>77]));
t(fn()=>$o->m(...gen([78,79,'b'=>80])));
t(fn()=>(new E(...[81,82],...['c'=>83]))->p);
t(fn()=>(new C(84,...['d'=>85,'r'=>86]))->p);
t(fn()=>(new $cc(...[]))->p);
t(fn()=>$cc::s(87,...new ArrayIterator([]),...[88],d: 89));
t(fn()=>(new C(...[90],zz: 91))->p);
t(fn()=>'C::s'(...['r'=>92],...[93,'zz'=>94,'r'=>95],...[96,97,'d'=>98]));
t(fn()=>(new E(...[99]))->p);
t(fn()=>$M->$zz(...[100,'r'=>101],...[102,103]));
t(fn()=>$o->m(...['c'=>104],...new ArrayIterator(['a'=>105,'b'=>106]),d: 107));
t(fn()=>$M->zz(108,...[],...new ArrayIterator([109,'d'=>110,'a'=>111]),...['d'=>112]));
t(fn()=>'C::s'(...['c'=>113,'a'=>114],...[115,'a'=>116,'b'=>117]));
t(fn()=>$o->$mm(118,119,...gen(['b'=>120,'d'=>121]),...[122,'r'=>123,'a'=>124]));
t(fn()=>$ff(...[125,'d'=>126,'b'=>127],...[128,129,'c'=>130]));
t(fn()=>(new E(131,...[132],...['a'=>133],...new ArrayIterator(['c'=>134])))->p);
t(fn()=>$o->viaSelf(...gen([]),...[],...[135,136,'c'=>137]));
t(fn()=>(new D(138,...[139,140,'b'=>141],...['r'=>142,'d'=>143],...gen([144,'a'=>145]),zz: 146))->p);
t(fn()=>(new E(...new ArrayIterator([147,'zz'=>148,'d'=>149])))->p);
t(fn()=>$M->$zz(...['r'=>150]));
t(fn()=>[$o,'m'](...['d'=>151],...[152,153]));
t(fn()=>$M->zz(...[154,155],...[156,'a'=>157]));
t(fn()=>$fc(...[158]));
t(fn()=>$o->viaSelf(159,160,...[],zz: 161));
t(fn()=>$cc::s(...['zz'=>162,'b'=>163],...[]));
t(fn()=>$o->viaSelf(...new ArrayIterator(['b'=>164,'zz'=>165]),...[166,'d'=>167,'c'=>168],c: 169));
