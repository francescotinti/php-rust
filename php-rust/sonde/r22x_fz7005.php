<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a,$b,...$r){$this->p=['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a,$b,...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a,$b,...$r){return ['a'=>$a,'b'=>$b,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$fc(...gen(['d'=>10,'c'=>11]),...[]));
t(fn()=>$o->$mm(...[12,'zz'=>13],...[14,15,'zz'=>16]));
t(fn()=>$o->$mm(...new ArrayIterator([]),...[17,'zz'=>18]));
t(fn()=>[$o,'m'](19,20,...[21,22],...[23,24,'d'=>25]));
t(fn()=>E::s(...['d'=>26],...gen([]),...['c'=>27,'a'=>28]));
t(fn()=>(new E(...[29],c: 30))->p);
t(fn()=>$o->$mm(31,...new ArrayIterator([32,'r'=>33,'c'=>34]),...['d'=>35],...gen([36,37,'b'=>38])));
t(fn()=>$fs(...gen([39,'c'=>40,'zz'=>41])));
t(fn()=>$o(42,43,...[44,45,'d'=>46]));
t(fn()=>M::zz(...new ArrayIterator([47,48]),...[49,50,'r'=>51]));
t(fn()=>$o(...[52,53,'b'=>54]));
t(fn()=>C::s(...[],...[55,'c'=>56],...[57,58],zz: 59));
t(fn()=>f(60,...[61,'c'=>62,'a'=>63],...new ArrayIterator([64,65,'r'=>66])));
t(fn()=>(new E(...[],...['d'=>67],b: 68))->p);
t(fn()=>$fs(69,70,...['a'=>71,'r'=>72]));
t(fn()=>C::s(73,...[74,75],...[76,'d'=>77,'zz'=>78],...[79,'d'=>80],a: 81));
t(fn()=>$fc(...new ArrayIterator(['a'=>82,'r'=>83]),...['zz'=>84]));
t(fn()=>f(...['d'=>85,'zz'=>86]));
t(fn()=>$fm(...['d'=>87,'r'=>88]));
t(fn()=>(new D(89,...[90,'zz'=>91],...[],a: 92))->p);
t(fn()=>[$o,'m'](...['r'=>93,'c'=>94]));
t(fn()=>'C::s'(95,...[96],...gen(['a'=>97,'d'=>98])));
t(fn()=>[$o,'m'](...[99,100],...[101,'zz'=>102],...[103]));
t(fn()=>$M->zz(...['d'=>104,'zz'=>105],...gen([]),...new ArrayIterator([106,'c'=>107,'zz'=>108]),a: 109));
t(fn()=>(new C(...[110,111,'a'=>112,'c'=>113],...new ArrayIterator([]),a: 114))->p);
t(fn()=>(new E(...[115,116,'b'=>117],zz: 118))->p);
t(fn()=>$M->$zz(...new ArrayIterator(['d'=>119])));
t(fn()=>$cl(...new ArrayIterator(['zz'=>120,'b'=>121]),...[122,'b'=>123],...['c'=>124,'d'=>125]));
t(fn()=>M::zz(...[126],...[127,'c'=>128]));
t(fn()=>$fm(129,130,...gen([131,132]),...gen(['c'=>133])));
t(fn()=>(new $cc(134,...[135,136,'b'=>137,'d'=>138],...new ArrayIterator([139]),...['d'=>140,'c'=>141]))->p);
t(fn()=>C::s(142,143,...[144,'r'=>145,'d'=>146],...new ArrayIterator([147])));
t(fn()=>$cl(...[148,'zz'=>149],...[150,151]));
t(fn()=>$cc::s(152,153,...gen([154]),...[],...['c'=>155,'zz'=>156]));
t(fn()=>$M->zz(157,...['a'=>158,'b'=>159],...gen([160]),...['r'=>161],r: 162));
t(fn()=>(new $cc(...['c'=>163,'b'=>164]))->p);
t(fn()=>$cc::s(...new ArrayIterator([])));
t(fn()=>$ff(165,...new ArrayIterator([166,'a'=>167,'b'=>168]),...gen([169,'r'=>170])));
t(fn()=>(new C(171,172,...gen([173,174,'c'=>175]),...['a'=>176,'d'=>177],...[178,'a'=>179,'zz'=>180],zz: 181))->p);
t(fn()=>$ff(...gen([182,'a'=>183,'zz'=>184]),...new ArrayIterator([185])));
