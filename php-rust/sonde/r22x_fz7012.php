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
t(fn()=>[$o,'m'](...[10,11]));
t(fn()=>E::s(...[12,'b'=>13],...[14],...[15,16,'d'=>17]));
t(fn()=>C::s(18,...[],r: 19));
t(fn()=>$cc::$ss(...new ArrayIterator(['c'=>20]),...new ArrayIterator([21,22]),...[23,24,'a'=>25]));
t(fn()=>$fs(...[26,27,'d'=>28,'c'=>29],...gen(['b'=>30]),...[31]));
t(fn()=>M::zz(32,33,...new ArrayIterator(['zz'=>34,'d'=>35]),...[36,37,'r'=>38,'d'=>39]));
t(fn()=>(new D(...[]))->p);
t(fn()=>$o->m(...[40,41],...[42,43]));
t(fn()=>E::s(...[44]));
t(fn()=>$o->m(...[45,'zz'=>46]));
t(fn()=>(new D(...new ArrayIterator([47,48,'a'=>49]),...[50]))->p);
t(fn()=>(new D(...gen(['zz'=>51,'b'=>52]),...[53,54,'b'=>55]))->p);
t(fn()=>(new E(...[56,'zz'=>57],r: 58))->p);
t(fn()=>$cc::s(59,...['a'=>60,'d'=>61],...[62,63,'c'=>64]));
t(fn()=>$fm(65,...[66,'r'=>67],...[68,69,'b'=>70],...[71,'d'=>72]));
t(fn()=>(new E(73,74,...['a'=>75,'r'=>76],d: 77))->p);
t(fn()=>(new $cc(...['a'=>78],...[79,'d'=>80],...[81,'d'=>82,'r'=>83],d: 84))->p);
t(fn()=>(new D(...['c'=>85,'a'=>86],d: 87))->p);
t(fn()=>(new $cc(88,89,...[90,'r'=>91],...[92,'c'=>93,'r'=>94],...[95,96]))->p);
t(fn()=>$cc::s(97,...[],...[98,'r'=>99],...gen([100])));
t(fn()=>f(101,102,...new ArrayIterator([103,104,'a'=>105,'r'=>106])));
t(fn()=>(new $cc(...['a'=>107],...[108],...[109,110]))->p);
t(fn()=>[$o,'m'](...[111,'c'=>112]));
t(fn()=>$cl(...[113,114,'zz'=>115],...[116,117],...[]));
t(fn()=>$cc::s(...['zz'=>118],...[119,120,'zz'=>121],...[122,'d'=>123],a: 124));
t(fn()=>M::zz(...[125],...['b'=>126],...new ArrayIterator([127,128]),c: 129));
t(fn()=>$ff(...['a'=>130,'c'=>131],...new ArrayIterator([132,133])));
t(fn()=>(new C(...[134]))->p);
t(fn()=>$o->$mm(135,...gen([136,137]),...['d'=>138],...[139,'b'=>140]));
t(fn()=>E::s(...['b'=>141,'a'=>142]));
t(fn()=>M::zz(...['zz'=>143]));
t(fn()=>$o->$mm(...[],...new ArrayIterator([144,145])));
t(fn()=>(new $cc(146,...[],...['b'=>147],...gen([148,149,'c'=>150]),r: 151))->p);
t(fn()=>$cc::$ss(...[152],...[153,'c'=>154],...[155,'zz'=>156]));
t(fn()=>E::s(157,158,...['d'=>159,'zz'=>160],...[161]));
t(fn()=>$M->zz(...['r'=>162],...[163,164,'r'=>165],b: 166));
t(fn()=>$cc::$ss(...new ArrayIterator(['c'=>167])));
t(fn()=>$o->$mm(...['r'=>168,'zz'=>169]));
t(fn()=>$o->viaSelf(...[170]));
t(fn()=>C::s(...[171,172,'r'=>173],...[174,'r'=>175]));
