<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a,$b=2,$c=3){$this->p=['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a,$b=2,$c=3){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a,$b=2,$c=3){return ['a'=>$a,'b'=>$b,'c'=>$c,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>(new D(...[10,11,'c'=>12,'r'=>13],b: 14))->p);
t(fn()=>$o(...[15],...new ArrayIterator([])));
t(fn()=>$o->$mm(...['a'=>16],...new ArrayIterator([17,'r'=>18,'d'=>19])));
t(fn()=>(new E(...gen([20,21,'c'=>22,'d'=>23]),...[24,'r'=>25,'d'=>26],...[27,'a'=>28,'r'=>29]))->p);
t(fn()=>'C::s'(30,...gen(['zz'=>31]),...[32,33,'d'=>34,'c'=>35]));
t(fn()=>$M->zz(...gen([36]),...[37,'d'=>38,'c'=>39],...gen([])));
t(fn()=>$cc::s(...['a'=>40],...[41,42]));
t(fn()=>$M->zz(...gen(['d'=>43]),...[44],...[],c: 45));
t(fn()=>$o->$mm(...[],...[46,47]));
t(fn()=>E::s(...['c'=>48,'r'=>49],...[50],r: 51));
t(fn()=>'C::s'(...[],...gen(['d'=>52,'r'=>53]),...[]));
t(fn()=>$o->$mm(54,55,...[56,'c'=>57],...gen([58,59,'r'=>60,'c'=>61]),...['b'=>62,'a'=>63]));
t(fn()=>C::s(...[],...[64,'zz'=>65],...[66,67],r: 68));
t(fn()=>(new E(...[],...[69]))->p);
t(fn()=>'C::s'(...['c'=>70],...gen([])));
t(fn()=>$fm(...[71,72,'zz'=>73]));
t(fn()=>(new C(...['c'=>74],...new ArrayIterator([])))->p);
t(fn()=>$fc(...gen([75,'a'=>76])));
t(fn()=>$cc::s(77,...[78,'zz'=>79],...[80,81],a: 82));
t(fn()=>f(...[],...['d'=>83]));
t(fn()=>$fs(84,...[85,86,'a'=>87]));
t(fn()=>$o->viaSelf(...['r'=>88]));
t(fn()=>$M->$zz(89,...[]));
t(fn()=>(new $cc(...[90,91]))->p);
t(fn()=>$cl(...gen([92,93]),...gen([94,95,'a'=>96,'zz'=>97])));
t(fn()=>C::s(...['c'=>98]));
t(fn()=>[$o,'m'](...gen([99,100,'zz'=>101])));
t(fn()=>$o(102,103,...gen(['b'=>104,'r'=>105])));
t(fn()=>$fm(...[106,'b'=>107,'a'=>108]));
t(fn()=>M::zz(...[109],...[110],...new ArrayIterator([])));
t(fn()=>$o->m(...[]));
t(fn()=>$fm(...[]));
t(fn()=>$fc(111,112,...gen(['d'=>113,'zz'=>114]),...gen([115,'a'=>116,'b'=>117]),...new ArrayIterator(['r'=>118,'zz'=>119])));
t(fn()=>f(...gen([]),...gen([120,121,'d'=>122,'b'=>123])));
t(fn()=>$fs(...new ArrayIterator([124,'c'=>125,'d'=>126])));
t(fn()=>(new D(...new ArrayIterator([])))->p);
t(fn()=>(new D(...new ArrayIterator([127]),...['r'=>128,'c'=>129],...[],b: 130))->p);
t(fn()=>f(131,...[132,133,'a'=>134,'zz'=>135],...['d'=>136,'b'=>137]));
t(fn()=>$cc::s(...[138,'r'=>139,'c'=>140],...[141]));
t(fn()=>(new D(...new ArrayIterator(['a'=>142]),...[143],...[144,145,'b'=>146,'r'=>147],a: 148))->p);
