<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct(?int $a=null,$b=2,...$r){$this->p=['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m(?int $a=null,$b=2,...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function(?int $a=null,$b=2,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$ff(...[10]));
t(fn()=>$cc::$ss(...[11],...['a'=>12],...new ArrayIterator([13,14])));
t(fn()=>$o->m(...[15,16,'d'=>17]));
t(fn()=>$cc::s(...[18,'b'=>19],...[20],zz: 21));
t(fn()=>(new C(22,...new ArrayIterator([23,'d'=>24])))->p);
t(fn()=>E::s(...[25,'r'=>26],d: 27));
t(fn()=>$fm(...[28],...[29,'zz'=>30,'c'=>31],...['zz'=>32]));
t(fn()=>$ff(33,...[]));
t(fn()=>(new E(34,...[35],...new ArrayIterator(['a'=>36])))->p);
t(fn()=>$cl(...['zz'=>37,'b'=>38],...['r'=>39],...new ArrayIterator([40,41])));
t(fn()=>$o->$mm(42,43,...gen([44,45,'r'=>46,'b'=>47]),...[48,'b'=>49,'r'=>50]));
t(fn()=>$fc(...[51,'r'=>52,'b'=>53]));
t(fn()=>$o->$mm(54,...['c'=>55],...[56,57,'b'=>58]));
t(fn()=>C::s(59,...[60,'r'=>61]));
t(fn()=>'C::s'(...[62,'a'=>63,'b'=>64]));
t(fn()=>$o(...[65,'d'=>66,'zz'=>67],...[68]));
t(fn()=>[$o,'m'](69,...[70,71],...gen([72]),...['a'=>73,'d'=>74]));
t(fn()=>(new E(75,...[76,'zz'=>77,'r'=>78],...[],...[79,'r'=>80,'b'=>81],b: 82))->p);
t(fn()=>$o->m(...gen([83,'d'=>84,'r'=>85]),...new ArrayIterator([86,87,'zz'=>88])));
t(fn()=>(new C(89,90,...new ArrayIterator(['zz'=>91]),...['c'=>92]))->p);
t(fn()=>$fm(93,...[94,95,'r'=>96],...[]));
t(fn()=>$cl(...['zz'=>97,'d'=>98]));
t(fn()=>$M->$zz(...new ArrayIterator([99,100,'c'=>101]),...['r'=>102],...[103,104]));
t(fn()=>(new $cc(...new ArrayIterator([105])))->p);
t(fn()=>$o->m(106,...['d'=>107,'zz'=>108],...new ArrayIterator([109,110]),...gen([111,112,'c'=>113]),r: 114));
t(fn()=>(new E(...gen([115,116,'r'=>117]),...[118,119,'c'=>120]))->p);
t(fn()=>C::s(121,...[122,123],...[]));
t(fn()=>$fm(...gen([]),...[124,'c'=>125,'b'=>126]));
t(fn()=>$fm(...[127],...[]));
t(fn()=>$cl(...[128,'c'=>129]));
t(fn()=>$cl(130,...[],...[131,132,'c'=>133]));
t(fn()=>'C::s'(...new ArrayIterator(['b'=>134,'a'=>135]),...[136,137,'zz'=>138,'r'=>139]));
t(fn()=>(new C(...new ArrayIterator(['r'=>140,'d'=>141]),...[142],...[143,'zz'=>144,'c'=>145]))->p);
t(fn()=>C::s(...[146,147,'r'=>148,'d'=>149]));
t(fn()=>$cl(...[150,151]));
t(fn()=>$cc::s(...['a'=>152,'d'=>153],...[154,155],...[156,157]));
t(fn()=>(new D(...[158,'r'=>159],...gen([160,'d'=>161]),c: 162))->p);
t(fn()=>$fs(163,164,...gen([165,166]),...[167,168,'d'=>169,'a'=>170],...[171,172]));
t(fn()=>'C::s'(...new ArrayIterator([173,'b'=>174,'zz'=>175])));
t(fn()=>$cc::s(...[176,177,'b'=>178],...[],a: 179));
