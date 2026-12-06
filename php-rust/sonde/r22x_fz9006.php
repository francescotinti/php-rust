<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct(int $a=1,string $b="s"){$this->p=['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function m(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} static function s(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m(int $a=1,string $b="s"){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function(int $a=1,string $b="s"){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>(new C(...[],zz: 10))->p);
t(fn()=>$o->viaSelf(...[],...[11,12],...[]));
t(fn()=>$ff(...[],...[13,"\0a"=>14,"5"=>15]));
t(fn()=>$fm(...[16,17,"\0a"=>18,'a'=>19],...[]));
t(fn()=>$fm(20,...[21,"\0a"=>22]));
t(fn()=>$o(...gen([23,24,"\0"=>25])));
t(fn()=>$cc::s(...['b'=>26],...[27,28,"\0a"=>29],...['zz'=>30],b: 31));
t(fn()=>(new E(32,33,...['b'=>34,"\0a"=>35],a: 36))->p);
t(fn()=>(new $cc(37,...new ArrayIterator(["a\0b"=>38]),r: 39))->p);
t(fn()=>$fc(...[40]));
t(fn()=>$cc::s(...[41,42,'b'=>43],...[44,45]));
t(fn()=>(new C(...[46,47,"a\0b"=>48,'r'=>49],...["\0a"=>50,"a\0b"=>51],...[]))->p);
t(fn()=>$cc::s(...[52,53,'r'=>54]));
t(fn()=>$cc::s(...[]));
t(fn()=>'C::s'(55,...[56],...[57,'r'=>58]));
t(fn()=>E::s(...[59,"5"=>60]));
t(fn()=>$cc::s(...[61,62,"5"=>63],...gen([64,'a'=>65]),...[66,'a'=>67,"a\0b"=>68]));
t(fn()=>$fs(...['a'=>69],...new ArrayIterator([70]),...[]));
t(fn()=>$fm(71,72,...['a'=>73],...[],...[74]));
t(fn()=>(new C(...new ArrayIterator([75,76,'r'=>77,"\0a"=>78]),...['a'=>79],...["a\0b"=>80,'zz'=>81],zz: 82))->p);
t(fn()=>$cc::$ss(83,84,...new ArrayIterator([]),...[85,"a\0b"=>86],...[87,88,"a\0b"=>89]));
t(fn()=>$o(...new ArrayIterator([90,91,"5"=>92])));
t(fn()=>(new C(...new ArrayIterator([]),...['b'=>93]))->p);
t(fn()=>E::s(94,...[95,96,"\0a"=>97],...[98,99,'r'=>100,'zz'=>101],...["5"=>102]));
t(fn()=>(new E(...[103],...[104]))->p);
t(fn()=>C::s(105,106,...new ArrayIterator(["a\0b"=>107]),...gen(['b'=>108]),...gen(['r'=>109,"5"=>110]),a: 111));
t(fn()=>$o(...[112,113]));
t(fn()=>$o(...["5"=>114],...[115,116,"5"=>117],...new ArrayIterator([])));
t(fn()=>M::zz(...[118,'b'=>119,"\0a"=>120]));
t(fn()=>$fc(...[121],...gen([]),...[122,"\0a"=>123]));
t(fn()=>(new D(...gen([124]),...new ArrayIterator([125,126,"\0a"=>127])))->p);
t(fn()=>(new E(...new ArrayIterator([128,129,'zz'=>130,"5"=>131]),...[132],b: 133))->p);
t(fn()=>C::s(...new ArrayIterator([])));
t(fn()=>$fc(134,...[135,136],...[]));
t(fn()=>$fc(137,138,...gen([139,140,'zz'=>141])));
t(fn()=>(new E(...gen([142]),...new ArrayIterator([143,144])))->p);
t(fn()=>(new C(145,...gen([146,"\0a"=>147]),...[148],...gen(["\0a"=>149])))->p);
t(fn()=>E::s(...gen([150]),...new ArrayIterator([151,"\0a"=>152]),b: 153));
t(fn()=>E::s(...['r'=>154,"a\0b"=>155],...new ArrayIterator([]),...[156,157]));
t(fn()=>'C::s'(...gen([158]),...[159,160]));
