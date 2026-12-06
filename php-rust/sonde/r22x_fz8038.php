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
t(fn()=>(new $cc(...[10],...[11,12]))->p);
t(fn()=>E::s(...new ArrayIterator([13,'b'=>14])));
t(fn()=>$ff(...[15,'r'=>16],...[17,'c'=>18]));
t(fn()=>f(19,20,...[21,'a'=>22],...[23,24,'r'=>25],...['zz'=>26],b: 27));
t(fn()=>'C::s'(...['b'=>28],...['c'=>29],...gen([30,31])));
t(fn()=>$cl(...[32]));
t(fn()=>$fc(...[]));
t(fn()=>(new $cc(...[33,'zz'=>34]))->p);
t(fn()=>(new E(...new ArrayIterator([35,36]),...new ArrayIterator([37,38,'r'=>39,'c'=>40]),...['r'=>41],r: 42))->p);
t(fn()=>(new E(...gen([43,'d'=>44,'r'=>45]),...[46,47],...[48,'zz'=>49,'b'=>50],c: 51))->p);
t(fn()=>(new D(52,...new ArrayIterator([53,54,'r'=>55]),...[56,57,'a'=>58],...[59,60],b: 61))->p);
t(fn()=>f(...new ArrayIterator(['c'=>62]),...new ArrayIterator([])));
t(fn()=>M::zz(63,64,...[65],...['d'=>66],...['r'=>67]));
t(fn()=>$ff(...['c'=>68],...gen([69,70,'a'=>71,'d'=>72]),...[73,74]));
t(fn()=>$o(...[75,'b'=>76,'r'=>77]));
t(fn()=>E::s(...[78,'d'=>79,'b'=>80],...new ArrayIterator([81,82]),b: 83));
t(fn()=>(new C(...[84,85,'r'=>86,'c'=>87],zz: 88))->p);
t(fn()=>$o(...['zz'=>89],...[]));
t(fn()=>E::s(...[90,91,'d'=>92,'c'=>93],...gen([94,95,'b'=>96,'c'=>97])));
t(fn()=>$o->viaSelf(...[98,'r'=>99,'d'=>100]));
t(fn()=>$M->$zz(101,102,...gen([103,104,'zz'=>105]),...[106]));
t(fn()=>$cc::$ss(...gen([107]),...['c'=>108]));
t(fn()=>$o(...[109,110,'a'=>111],...[]));
t(fn()=>$cl(...[112],...[113,114,'a'=>115,'zz'=>116]));
t(fn()=>E::s(117,...gen([118,'b'=>119])));
t(fn()=>$fm(120,121,...[122,123]));
t(fn()=>(new D(124,...[]))->p);
t(fn()=>$o->m(...['c'=>125]));
t(fn()=>(new C(...[126,'r'=>127],...[128]))->p);
t(fn()=>(new C(...gen([129])))->p);
t(fn()=>f(130,131,...['r'=>132],...gen([133,134,'a'=>135]),...[136,137],c: 138));
t(fn()=>$cc::$ss(...[139,140,'zz'=>141],...gen(['a'=>142,'r'=>143])));
t(fn()=>'C::s'(...[144,145,'b'=>146,'c'=>147]));
t(fn()=>E::s(148,...[149,'b'=>150,'zz'=>151],...[152,153,'d'=>154],c: 155));
t(fn()=>(new $cc(156,157,...['r'=>158],...[159,'zz'=>160,'d'=>161],d: 162))->p);
t(fn()=>'C::s'(...[163,164,'d'=>165,'zz'=>166]));
t(fn()=>$o(167,168,...[169,'a'=>170,'d'=>171]));
t(fn()=>$cl(172,173,...[]));
t(fn()=>M::zz(...[]));
t(fn()=>M::zz(174,...gen([175,176,'a'=>177]),...new ArrayIterator([178]),...new ArrayIterator([179,180])));
