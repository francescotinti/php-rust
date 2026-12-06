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
t(fn()=>'C::s'(...[10,'b'=>11,'c'=>12]));
t(fn()=>'C::s'(13,14,...['zz'=>15]));
t(fn()=>(new D(...[16,17,'r'=>18,'d'=>19],...new ArrayIterator(['c'=>20,'d'=>21]),...['a'=>22],r: 23))->p);
t(fn()=>$o->$mm(...[]));
t(fn()=>(new C(24,...[25,26,'r'=>27]))->p);
t(fn()=>[$o,'m'](...[28,29]));
t(fn()=>$fs(...new ArrayIterator(['b'=>30,'a'=>31]),...['d'=>32,'b'=>33],...[34,'d'=>35]));
t(fn()=>$fs(...['c'=>36]));
t(fn()=>'C::s'(...[37,38,'a'=>39,'c'=>40]));
t(fn()=>$o->viaSelf(...[],...[]));
t(fn()=>f(...new ArrayIterator([]),...new ArrayIterator([41,42,'d'=>43]),zz: 44));
t(fn()=>[$o,'m'](...[45,'a'=>46,'c'=>47],...new ArrayIterator([48,49]),...[50,51,'a'=>52]));
t(fn()=>$M->$zz(...[53,'a'=>54],...new ArrayIterator([55,'r'=>56,'b'=>57])));
t(fn()=>M::zz(58,59,...['r'=>60,'d'=>61],...[62,63,'r'=>64],r: 65));
t(fn()=>(new $cc(66,...['a'=>67],...[68]))->p);
t(fn()=>f(...['r'=>69]));
t(fn()=>$o->viaSelf(...[70,71,'r'=>72],...[73,74,'d'=>75,'r'=>76]));
t(fn()=>(new E(...[77,'r'=>78,'zz'=>79]))->p);
t(fn()=>$fc(...gen([80,'c'=>81]),...gen([82,'b'=>83,'c'=>84])));
t(fn()=>f(...['r'=>85,'a'=>86],...[87]));
t(fn()=>f(...new ArrayIterator([])));
t(fn()=>f(...[88,89,'a'=>90]));
t(fn()=>(new D(...gen([]),...[91,92]))->p);
t(fn()=>f(93,...gen([94,95,'c'=>96,'zz'=>97]),...['b'=>98,'d'=>99],...new ArrayIterator([100,101,'a'=>102])));
t(fn()=>$o->$mm(103,104,...['r'=>105,'c'=>106],...['zz'=>107,'b'=>108]));
t(fn()=>$fm(...new ArrayIterator([109,110,'b'=>111,'d'=>112])));
t(fn()=>(new D(113,...[114,115],...[],a: 116))->p);
t(fn()=>(new E(...['d'=>117],...gen(['d'=>118])))->p);
t(fn()=>$o->m(119,...[120,121]));
t(fn()=>f(...new ArrayIterator([122]),...[123]));
t(fn()=>C::s(...[124,'d'=>125]));
t(fn()=>(new $cc(126,127,...[]))->p);
t(fn()=>$o(128,129,...['b'=>130,'zz'=>131],...[132,133,'a'=>134],...[135,'zz'=>136,'r'=>137]));
t(fn()=>(new D(138,...gen([139,'b'=>140,'d'=>141]),...[142,143,'b'=>144]))->p);
t(fn()=>$o->viaSelf(145,146,...gen([147,148,'d'=>149]),...gen([150,'b'=>151]),...[152,'d'=>153,'c'=>154]));
t(fn()=>$cc::$ss(...gen([155,'zz'=>156,'b'=>157]),...[158,'b'=>159,'zz'=>160]));
t(fn()=>(new D(161,162,...new ArrayIterator([163,164,'zz'=>165])))->p);
t(fn()=>$o(...['b'=>166],...[167,'a'=>168,'c'=>169]));
t(fn()=>f(...gen([170]),...['a'=>171]));
t(fn()=>$M->$zz(172,...gen([173,174,'r'=>175,'b'=>176])));
