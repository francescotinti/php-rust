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
t(fn()=>[$o,'m'](...new ArrayIterator(['b'=>10])));
t(fn()=>$cc::$ss(...new ArrayIterator([11,'a'=>12])));
t(fn()=>(new $cc(...new ArrayIterator([13,"\0"=>14]),...[15],...[16,17,"5"=>18],r: 19))->p);
t(fn()=>(new E(20,21,...[22,'b'=>23,"\0"=>24],...new ArrayIterator([25,"\0"=>26])))->p);
t(fn()=>C::s(27,...[28,29,"\0a"=>30,'a'=>31],...[32,"\0"=>33,"a\0b"=>34]));
t(fn()=>f(35,36,...[],b: 37));
t(fn()=>E::s(...new ArrayIterator([38,39,"\0a"=>40,'r'=>41])));
t(fn()=>$fc(...["5"=>42],...["5"=>43]));
t(fn()=>'C::s'(...[44,45,"\0"=>46,'r'=>47]));
t(fn()=>[$o,'m'](...[48,49]));
t(fn()=>(new E(...[50,51,'r'=>52],...[]))->p);
t(fn()=>$cc::s(...[53]));
t(fn()=>f(...new ArrayIterator([54,55,"\0a"=>56])));
t(fn()=>$cc::s(...new ArrayIterator([57]),...[58,'zz'=>59,'b'=>60],...['zz'=>61]));
t(fn()=>(new E(...gen([62,'r'=>63]),...["a\0b"=>64],b: 65))->p);
t(fn()=>$o->viaSelf(...gen([66,67]),...[],...["\0a"=>68,"\0"=>69]));
t(fn()=>M::zz(...[70],b: 71));
t(fn()=>$ff(...[72]));
t(fn()=>[$o,'m'](...gen([73,'r'=>74,"a\0b"=>75]),...['r'=>76],...["a\0b"=>77,'b'=>78]));
t(fn()=>M::zz(...[79]));
t(fn()=>$ff(80,...['b'=>81,"\0"=>82],...[83,84,'zz'=>85],...new ArrayIterator([86,'a'=>87,"\0a"=>88])));
t(fn()=>$ff(...[89]));
t(fn()=>$fm(...new ArrayIterator(['zz'=>90,"5"=>91]),...[92],...new ArrayIterator([93])));
t(fn()=>$cl(...new ArrayIterator([]),...gen([94,'a'=>95])));
t(fn()=>$o->viaSelf(...['b'=>96,'r'=>97]));
t(fn()=>$ff(98,...[99,100,"\0"=>101],...[102,"a\0b"=>103,'zz'=>104]));
t(fn()=>$o->viaSelf(105,...[106,107],...['b'=>108],...[109,'r'=>110]));
t(fn()=>$M->zz(...[111,'zz'=>112],...[113,'b'=>114],...[115]));
t(fn()=>$M->zz(...new ArrayIterator([116,'a'=>117]),...["\0"=>118,'b'=>119],...[120,"\0"=>121,'zz'=>122],b: 123));
t(fn()=>M::zz(...gen([])));
t(fn()=>$fs(...new ArrayIterator([124,'zz'=>125])));
t(fn()=>$ff(126,127,...gen([128,'zz'=>129]),...['r'=>130,'b'=>131]));
t(fn()=>C::s(...gen([]),...[132,133,'r'=>134]));
t(fn()=>$cc::s(...[135,"\0"=>136]));
t(fn()=>$o(137,138,...[139,140]));
t(fn()=>C::s(...new ArrayIterator([141,'a'=>142])));
t(fn()=>$cc::$ss(143,144,...[145,146,'zz'=>147,"\0"=>148]));
t(fn()=>(new $cc(...["a\0b"=>149],zz: 150))->p);
t(fn()=>$cl(151,...["a\0b"=>152]));
t(fn()=>f(153,154,...[155,"\0"=>156],...[157],zz: 158));
