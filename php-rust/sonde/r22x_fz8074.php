<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,int ...$r){$this->p=['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,int ...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,int ...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$fm(...['c'=>10],...[11,'d'=>12]));
t(fn()=>$cc::$ss(...[13,14,'r'=>15],...[],...new ArrayIterator([16,'d'=>17,'b'=>18])));
t(fn()=>(new $cc(...[],...[19],...[20,'zz'=>21,'a'=>22]))->p);
t(fn()=>'C::s'(...new ArrayIterator([23]),...new ArrayIterator([24,'b'=>25,'c'=>26]),...[27]));
t(fn()=>$o->$mm(28,...gen([29,30,'a'=>31]),...[32,'b'=>33,'d'=>34]));
t(fn()=>$M->$zz(35,...[36],...['b'=>37]));
t(fn()=>$o->$mm(38,39,...new ArrayIterator(['d'=>40])));
t(fn()=>E::s(...[],...gen([41,42])));
t(fn()=>$fs(...gen(['a'=>43])));
t(fn()=>C::s(...[44,'r'=>45,'c'=>46],...[47,48],...['a'=>49,'r'=>50]));
t(fn()=>(new C(51,...[52,'c'=>53],...['d'=>54,'c'=>55],...[56,57],b: 58))->p);
t(fn()=>$cl(...[59,'r'=>60],...new ArrayIterator(['a'=>61,'zz'=>62])));
t(fn()=>[$o,'m'](...[63,64,'b'=>65,'r'=>66]));
t(fn()=>$fm(...[],...new ArrayIterator([67,68,'d'=>69]),...['a'=>70,'d'=>71]));
t(fn()=>M::zz(72,73,...['a'=>74],...[75,76,'b'=>77],...[78,'b'=>79]));
t(fn()=>$cc::s(...new ArrayIterator(['d'=>80])));
t(fn()=>$ff(81,82,...gen(['c'=>83]),...[84,85,'a'=>86]));
t(fn()=>$o->m(87,...[88],...[],c: 89));
t(fn()=>E::s(...['c'=>90],...[91,92]));
t(fn()=>C::s(...['c'=>93],...gen([])));
t(fn()=>$ff(...gen([]),...[94,95,'b'=>96,'a'=>97],...[98,99]));
t(fn()=>$fm(...['c'=>100,'a'=>101],...gen([]),...[102,103,'r'=>104]));
t(fn()=>$ff(...[105,106],...[],...['zz'=>107,'r'=>108]));
t(fn()=>$o->viaSelf(...['r'=>109,'d'=>110],b: 111));
t(fn()=>(new $cc(...new ArrayIterator([112,'b'=>113,'r'=>114])))->p);
t(fn()=>(new C(...[115,'c'=>116,'b'=>117],...new ArrayIterator(['r'=>118,'zz'=>119])))->p);
t(fn()=>M::zz(...[120,121],...gen([]),...gen([122]),b: 123));
t(fn()=>$cl(124,...[125,'r'=>126,'d'=>127],...gen([128,129])));
t(fn()=>$M->$zz(...[130,131,'c'=>132],...[133,134,'c'=>135]));
t(fn()=>(new $cc(...[136],...gen([137,138,'zz'=>139]),...[140,141,'r'=>142,'d'=>143]))->p);
t(fn()=>$o->$mm(...new ArrayIterator([144,'d'=>145,'r'=>146]),...gen([147,148])));
t(fn()=>$o->viaSelf(149,...new ArrayIterator([150]),...[151,152]));
t(fn()=>$o(...[153]));
t(fn()=>$o->viaSelf(...[154,155,'a'=>156,'d'=>157],...[158,'b'=>159,'d'=>160],d: 161));
t(fn()=>$cc::s(...['a'=>162],...gen([163,164]),...[165,166,'c'=>167,'r'=>168],a: 169));
t(fn()=>M::zz(170,171,...[172,'d'=>173,'c'=>174],zz: 175));
t(fn()=>$fs(...[176,'r'=>177,'b'=>178],...new ArrayIterator(['a'=>179,'c'=>180]),...new ArrayIterator(['a'=>181,'c'=>182])));
t(fn()=>[$o,'m'](183,...[],...['d'=>184],...new ArrayIterator([185])));
t(fn()=>f(186,...gen([187])));
t(fn()=>$cc::s(188,189,...[190,191],...new ArrayIterator([192,'a'=>193]),...[194,195]));
