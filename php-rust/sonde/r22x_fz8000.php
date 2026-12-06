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
t(fn()=>$cc::s(...[10,'a'=>11,'b'=>12],...[13,14],...[15]));
t(fn()=>'C::s'(16,17,...['b'=>18],...gen([19,20]),...[21]));
t(fn()=>f(22,...[23,'zz'=>24,'b'=>25],...[26,'b'=>27,'a'=>28],...[29,'a'=>30],b: 31));
t(fn()=>$o->m(...gen([32,'d'=>33]),...[34,35,'a'=>36,'r'=>37],...[38,'b'=>39]));
t(fn()=>M::zz(...new ArrayIterator([40,'c'=>41])));
t(fn()=>$fs(...[42,43,'r'=>44],...[45,'a'=>46],...['r'=>47,'a'=>48]));
t(fn()=>C::s(...[49,50,'d'=>51]));
t(fn()=>$fm(...gen([52,53,'c'=>54])));
t(fn()=>$o->viaSelf(55,...[56],...new ArrayIterator([57,58,'b'=>59]),...gen([60,61,'r'=>62,'d'=>63])));
t(fn()=>$cl(...gen([64,65,'d'=>66]),...['zz'=>67]));
t(fn()=>$o(...['r'=>68]));
t(fn()=>$cc::$ss(...[69,70]));
t(fn()=>E::s(...[71,'r'=>72,'zz'=>73]));
t(fn()=>(new C(...gen([74,'a'=>75,'b'=>76]),...new ArrayIterator([]),a: 77))->p);
t(fn()=>$fs(...[78,'d'=>79,'b'=>80]));
t(fn()=>C::s(81,82,...gen([83,84,'c'=>85,'zz'=>86]),c: 87));
t(fn()=>$o->m(...[88,89,'d'=>90],...['a'=>91],...['r'=>92],zz: 93));
t(fn()=>$M->zz(94,95,...['a'=>96,'zz'=>97],...new ArrayIterator([98,'d'=>99])));
t(fn()=>$o->$mm(...['zz'=>100,'c'=>101]));
t(fn()=>$fm(...['d'=>102]));
t(fn()=>C::s(...[103,'a'=>104],...new ArrayIterator([105,106,'zz'=>107]),...[108,109,'zz'=>110],d: 111));
t(fn()=>(new C(...new ArrayIterator([112,113,'c'=>114,'zz'=>115]),zz: 116))->p);
t(fn()=>$o(...[117,118,'d'=>119,'zz'=>120]));
t(fn()=>C::s(...new ArrayIterator([121,'zz'=>122,'b'=>123]),...['c'=>124]));
t(fn()=>$o->$mm(...['r'=>125]));
t(fn()=>$o->viaSelf(...[126,'a'=>127]));
t(fn()=>$fc(128,...[129,130,'d'=>131],...gen([132,'r'=>133,'a'=>134]),...[135,136,'a'=>137]));
t(fn()=>$cc::$ss(...[138,139,'zz'=>140,'b'=>141]));
t(fn()=>$cc::$ss(142,143,...[144],...gen(['d'=>145]),...gen(['zz'=>146,'c'=>147])));
t(fn()=>$cc::s(...[148,'zz'=>149],...new ArrayIterator(['a'=>150]),...gen([])));
t(fn()=>(new C(...[151,152,'r'=>153,'zz'=>154],...new ArrayIterator([155,'d'=>156,'a'=>157]),...[158,159,'d'=>160],d: 161))->p);
t(fn()=>E::s(...[162,163,'d'=>164]));
t(fn()=>(new E(165,166,...[]))->p);
t(fn()=>$cl(167,168,...[169,'a'=>170,'r'=>171],...['c'=>172]));
t(fn()=>$cc::s(...[173,'zz'=>174,'d'=>175],...[],...[176,177,'a'=>178],r: 179));
t(fn()=>$M->$zz(...gen(['zz'=>180])));
t(fn()=>$M->$zz(...[181]));
t(fn()=>$cc::s(182,183,...new ArrayIterator(['r'=>184]),...[185,'c'=>186,'a'=>187],r: 188));
t(fn()=>f(189,...new ArrayIterator([190]),...new ArrayIterator([191,192,'zz'=>193])));
t(fn()=>[$o,'m'](194,...new ArrayIterator([195,196])));
