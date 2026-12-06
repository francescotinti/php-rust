<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a,$b){$this->p=['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a,$b){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>(new E(...new ArrayIterator([])))->p);
t(fn()=>(new E(...[10,'d'=>11,'c'=>12]))->p);
t(fn()=>f(...[13,14,'r'=>15,'zz'=>16],...gen([]),...[17,18,'b'=>19]));
t(fn()=>$o->$mm(20,21,...[],...gen([22,23,'r'=>24,'b'=>25]),...new ArrayIterator([26,27])));
t(fn()=>$M->$zz(28,29,...[30,'zz'=>31]));
t(fn()=>$fc(32,...new ArrayIterator([33,34,'b'=>35]),...['b'=>36]));
t(fn()=>(new $cc(...[]))->p);
t(fn()=>(new D(...[37,38],...[39,40,'b'=>41,'c'=>42],...[43,'d'=>44]))->p);
t(fn()=>(new $cc(...['zz'=>45],...[46,'d'=>47,'b'=>48],...[]))->p);
t(fn()=>M::zz(49,...[50,51]));
t(fn()=>$o(52,...[53,54,'a'=>55]));
t(fn()=>(new E(...[]))->p);
t(fn()=>(new C(...[56,'b'=>57,'c'=>58],...[59,60]))->p);
t(fn()=>$o->viaSelf(...[61,62,'c'=>63],...[64,'a'=>65],...gen(['d'=>66,'zz'=>67])));
t(fn()=>M::zz(...[68,69,'zz'=>70],...['zz'=>71],...[72,73,'a'=>74]));
t(fn()=>$ff(...new ArrayIterator(['r'=>75])));
t(fn()=>$cc::$ss(...gen([]),...['c'=>76,'zz'=>77],...['c'=>78]));
t(fn()=>$ff(...[79,80]));
t(fn()=>$fc(...new ArrayIterator([81,'c'=>82]),...[83,'b'=>84]));
t(fn()=>$o(...['d'=>85,'c'=>86],...[87],...gen([88,'a'=>89,'b'=>90])));
t(fn()=>$o->m(91,...['b'=>92],...gen([93,94,'d'=>95,'b'=>96]),...[97,98]));
t(fn()=>'C::s'(99,100,...new ArrayIterator([101])));
t(fn()=>$o(...new ArrayIterator([102,103,'c'=>104]),...[105]));
t(fn()=>[$o,'m'](...['a'=>106],...gen([107,108,'b'=>109,'d'=>110]),...[111,112,'b'=>113,'a'=>114]));
t(fn()=>$M->zz(...[115,116,'b'=>117]));
t(fn()=>$cl(118,...['r'=>119],...[120,'c'=>121],...['r'=>122,'c'=>123]));
t(fn()=>(new $cc(...[124,125,'b'=>126,'a'=>127],...[],...[128,129,'c'=>130],zz: 131))->p);
t(fn()=>[$o,'m'](...[132,'a'=>133],...[134,135]));
t(fn()=>$o->viaSelf(...[136,'r'=>137]));
t(fn()=>$M->$zz(138,...[139,140,'r'=>141]));
t(fn()=>$cc::$ss(...new ArrayIterator([142])));
t(fn()=>$cc::$ss(...['c'=>143]));
t(fn()=>f(...new ArrayIterator([144,145,'c'=>146,'zz'=>147])));
t(fn()=>(new $cc(...[148,149,'c'=>150,'d'=>151]))->p);
t(fn()=>$o->m(...[],...[152,153],...[154],a: 155));
t(fn()=>f(156,157,...[158,159,'c'=>160,'a'=>161]));
t(fn()=>$cl(...[],...gen([162,'zz'=>163])));
t(fn()=>E::s(164,...[165,'c'=>166],...[167,168,'b'=>169]));
t(fn()=>(new $cc(170,...[171]))->p);
t(fn()=>$cc::$ss(...[172]));
