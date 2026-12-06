<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct(...$r){$this->p=['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m(...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function(...$r){return ['r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>(new $cc(...['r'=>10,'b'=>11],c: 12))->p);
t(fn()=>$o(...[13],...['d'=>14],...[15,'c'=>16,'d'=>17]));
t(fn()=>$fc(...['a'=>18],...[19,'d'=>20,'zz'=>21],...[22,'a'=>23]));
t(fn()=>'C::s'(...new ArrayIterator([24,'a'=>25,'zz'=>26]),...[27,'c'=>28]));
t(fn()=>$o->m(...[29,'a'=>30]));
t(fn()=>$fm(...gen([31,32,'d'=>33]),...[]));
t(fn()=>E::s(...gen([34,'d'=>35]),...[36,'a'=>37]));
t(fn()=>$M->$zz(...new ArrayIterator([]),...['d'=>38,'c'=>39],...[40,'zz'=>41,'c'=>42]));
t(fn()=>(new E(43,...gen([44,45,'b'=>46,'d'=>47]),...[48,49],...[50,'c'=>51]))->p);
t(fn()=>(new E(...[52,53,'d'=>54],...[55,56,'zz'=>57]))->p);
t(fn()=>M::zz(...new ArrayIterator([58,59,'b'=>60,'r'=>61]),...[62],...['r'=>63,'zz'=>64]));
t(fn()=>$cc::$ss(...new ArrayIterator([]),...gen([65,'r'=>66])));
t(fn()=>$o->m(...new ArrayIterator(['r'=>67,'zz'=>68]),...[69,70,'c'=>71],...[72,'zz'=>73]));
t(fn()=>'C::s'(74,...[75,'zz'=>76,'b'=>77]));
t(fn()=>$o->$mm(...new ArrayIterator(['b'=>78,'a'=>79])));
t(fn()=>$M->zz(80,81,...[82,83],r: 84));
t(fn()=>$o(85,86,...[87,88,'d'=>89,'zz'=>90]));
t(fn()=>$fm(...[91,'d'=>92],...['d'=>93,'a'=>94]));
t(fn()=>$fc(...[95,96,'r'=>97],...new ArrayIterator(['r'=>98,'c'=>99]),...[]));
t(fn()=>$fm(100,101,...new ArrayIterator([102,'d'=>103]),...gen([104,105,'zz'=>106,'c'=>107])));
t(fn()=>(new C(...gen([108]),...[109,'b'=>110,'r'=>111]))->p);
t(fn()=>$o->$mm(...[112,'c'=>113,'r'=>114]));
t(fn()=>$o(115,116,...[117],...[118,'d'=>119,'b'=>120],...[121,'d'=>122]));
t(fn()=>$cl(123,124,...[125,126,'c'=>127,'d'=>128],...[129],...gen([130,131,'b'=>132])));
t(fn()=>[$o,'m'](133,134,...['r'=>135,'zz'=>136],...[137,'b'=>138]));
t(fn()=>$ff(139,...[140,141,'r'=>142],...[143]));
t(fn()=>$M->$zz(...[144,'r'=>145,'zz'=>146],...['c'=>147,'a'=>148]));
t(fn()=>(new C(149,150,...new ArrayIterator([151,152,'a'=>153,'r'=>154]),...[155,'b'=>156,'r'=>157]))->p);
t(fn()=>$ff(...gen([158,'a'=>159])));
t(fn()=>$o->viaSelf(...new ArrayIterator(['zz'=>160])));
t(fn()=>$ff(...[161,162,'d'=>163],...[164,165]));
t(fn()=>$M->$zz(...['d'=>166,'c'=>167]));
t(fn()=>$o->m(...gen(['b'=>168]),...[169,'r'=>170],...[],b: 171));
t(fn()=>C::s(172,...[173,174,'d'=>175,'zz'=>176],...['a'=>177],...[178,179,'b'=>180]));
t(fn()=>f(...gen(['a'=>181]),...new ArrayIterator([]),...[],zz: 182));
t(fn()=>$o->viaSelf(...[183,184,'zz'=>185,'c'=>186],...['a'=>187,'r'=>188]));
t(fn()=>f(...[189,'b'=>190,'r'=>191],...gen([192]),c: 193));
t(fn()=>$cc::$ss(...[194,195,'c'=>196,'b'=>197]));
t(fn()=>$cl(...['zz'=>198,'b'=>199],...['zz'=>200,'b'=>201],...['c'=>202,'r'=>203]));
t(fn()=>$o->m(204,...new ArrayIterator([205,'zz'=>206]),...[],...gen(['d'=>207])));
