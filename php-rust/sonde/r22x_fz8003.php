<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,...$r){$this->p=['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>'C::s'(...new ArrayIterator([10,'a'=>11,'zz'=>12])));
t(fn()=>$cc::s(...[13,14],...[]));
t(fn()=>(new C(...['b'=>15,'a'=>16],...gen(['zz'=>17])))->p);
t(fn()=>f(...[18],...[19,20,'b'=>21],...[22,'d'=>23,'a'=>24],b: 25));
t(fn()=>f(26,...[27,'d'=>28]));
t(fn()=>'C::s'(...[29]));
t(fn()=>$o->$mm(...[]));
t(fn()=>(new $cc(...new ArrayIterator([30,31]),...[]))->p);
t(fn()=>[$o,'m'](32,33,...['b'=>34,'a'=>35],...['a'=>36],...[37,'r'=>38]));
t(fn()=>$o->$mm(39,40,...['c'=>41,'zz'=>42]));
t(fn()=>C::s(43,...[44,45,'d'=>46,'a'=>47],...[48]));
t(fn()=>$o->$mm(49,50,...new ArrayIterator([51,'r'=>52]),...['b'=>53]));
t(fn()=>(new $cc(...gen([54]),...gen([55,'zz'=>56,'c'=>57])))->p);
t(fn()=>$o->m(...[58],...[59],...gen([])));
t(fn()=>E::s(...gen([60,61]),...[62],...[63,'c'=>64,'a'=>65]));
t(fn()=>$M->zz(...[66,67,'b'=>68],c: 69));
t(fn()=>M::zz(...gen([70,71])));
t(fn()=>$o->$mm(...['b'=>72],...['zz'=>73,'r'=>74],...['d'=>75]));
t(fn()=>(new $cc(76,77,...[78,79,'r'=>80],...[81,82,'r'=>83,'c'=>84]))->p);
t(fn()=>(new C(85,...[86],...new ArrayIterator([87,88,'zz'=>89])))->p);
t(fn()=>(new D(90,...gen([91,92]),...gen([93,94,'a'=>95,'r'=>96]),...[97,98,'a'=>99]))->p);
t(fn()=>$ff(...[100,101,'a'=>102,'c'=>103],...['zz'=>104],...['b'=>105]));
t(fn()=>f(106,...[107,108,'r'=>109]));
t(fn()=>(new C(...[110,111,'a'=>112],...['r'=>113,'zz'=>114],zz: 115))->p);
t(fn()=>$o->viaSelf(...new ArrayIterator([116,117,'b'=>118]),...['b'=>119,'zz'=>120],...[]));
t(fn()=>$cc::$ss(...[121,122,'d'=>123],...[124,125,'r'=>126,'d'=>127]));
t(fn()=>E::s(...new ArrayIterator([128,'c'=>129]),b: 130));
t(fn()=>(new C(131,...gen([132,133,'d'=>134,'zz'=>135]),...[136,137,'b'=>138,'a'=>139]))->p);
t(fn()=>C::s(...new ArrayIterator([140,141,'r'=>142,'c'=>143])));
t(fn()=>(new D(144,145,...[146,147],...['d'=>148]))->p);
t(fn()=>C::s(149,...[],...[150,'d'=>151]));
t(fn()=>$fm(...gen([152,153,'c'=>154]),...[155,156]));
t(fn()=>$o->viaSelf(157,158,...[159,160,'r'=>161,'d'=>162]));
t(fn()=>$o(163,164,...new ArrayIterator([165,166])));
t(fn()=>$ff(167,168,...['c'=>169,'a'=>170],...[171,'c'=>172,'b'=>173]));
t(fn()=>(new $cc(...[174,'b'=>175,'d'=>176]))->p);
t(fn()=>(new D(...gen([]),...[177],...new ArrayIterator([178,179])))->p);
t(fn()=>(new $cc(...[180,'a'=>181],b: 182))->p);
t(fn()=>(new E(...gen([183])))->p);
t(fn()=>$cc::$ss(...[184,185,'a'=>186,'d'=>187],...gen([188,'zz'=>189]),...gen([190,'d'=>191,'zz'=>192])));
