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
t(fn()=>(new E(...gen([10,"a\0b"=>11]),...[12,13]))->p);
t(fn()=>$M->zz(...['b'=>14,'zz'=>15],...gen([16,17]),...[18,19,'b'=>20]));
t(fn()=>$cc::s(...[21,22]));
t(fn()=>(new $cc(...[23,24,'r'=>25],...["a\0b"=>26],...[]))->p);
t(fn()=>$fs(...[27,"a\0b"=>28,'zz'=>29]));
t(fn()=>$o->$mm(30,...gen([31,32,'b'=>33,'r'=>34]),...["a\0b"=>35,'r'=>36]));
t(fn()=>$fs(...[],...[37,38],...['a'=>39]));
t(fn()=>$cc::$ss(40,...[],...[]));
t(fn()=>$M->$zz(...['zz'=>41,"a\0b"=>42]));
t(fn()=>(new C(...[43,44,'a'=>45]))->p);
t(fn()=>$M->zz(...[46,47,"\0a"=>48],...["\0a"=>49],...[],b: 50));
t(fn()=>C::s(...[51,52]));
t(fn()=>(new $cc(...["\0"=>53,'a'=>54],...[55],...[56]))->p);
t(fn()=>E::s(57,58,...["5"=>59,"\0"=>60]));
t(fn()=>$cc::s(...new ArrayIterator([61,"\0a"=>62]),...['a'=>63,'b'=>64],zz: 65));
t(fn()=>$cc::$ss(...[66,67,'a'=>68],...new ArrayIterator([69,70,'zz'=>71])));
t(fn()=>f(...[],...['b'=>72,'r'=>73],b: 74));
t(fn()=>f(...[75,"\0"=>76],...[77],...["5"=>78,"\0"=>79]));
t(fn()=>$fc(...new ArrayIterator([]),...[80,81,"a\0b"=>82,"\0"=>83]));
t(fn()=>$cc::$ss(...[],...[84,85,"\0"=>86],...[87,88,'r'=>89]));
t(fn()=>$fc(...gen(["\0"=>90])));
t(fn()=>(new E(91,...new ArrayIterator(["\0"=>92,'zz'=>93])))->p);
t(fn()=>$fs(...new ArrayIterator(['zz'=>94]),...[95,96,"\0"=>97]));
t(fn()=>$o->viaSelf(...[98,99,"5"=>100,"\0a"=>101]));
t(fn()=>$o->m(...[102,103],...[104]));
t(fn()=>[$o,'m'](...[105,106,"5"=>107]));
t(fn()=>$ff(...new ArrayIterator([108,"a\0b"=>109,'r'=>110]),...new ArrayIterator([111])));
t(fn()=>(new $cc(...[112],...gen([113]),...['a'=>114,"\0a"=>115]))->p);
t(fn()=>[$o,'m'](116,117,...gen([118,119,'a'=>120,"\0a"=>121]),...["\0a"=>122,"\0"=>123]));
t(fn()=>$fm(...new ArrayIterator([124,125])));
t(fn()=>$o->viaSelf(126,127,...gen(['zz'=>128])));
t(fn()=>$o->m(...[129,130],...[131,132]));
t(fn()=>$M->zz(133,134,...[135,136]));
t(fn()=>[$o,'m'](...[137,138]));
t(fn()=>E::s(...[139,140,"\0a"=>141]));
t(fn()=>$cl(...new ArrayIterator([142,143]),...[144,145],...["\0"=>146,'r'=>147]));
t(fn()=>(new $cc(...new ArrayIterator([148,149,'b'=>150]),...[151,152],...[153,'a'=>154],zz: 155))->p);
t(fn()=>$cc::s(156,157,...['zz'=>158,'b'=>159],...[160,161,'b'=>162,'zz'=>163]));
t(fn()=>$M->zz(164,...[165,166],...[167]));
t(fn()=>$o->viaSelf(...[168,'a'=>169],...[170,171,"\0"=>172],...gen(["\0"=>173,"a\0b"=>174]),r: 175));
