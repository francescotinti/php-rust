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
t(fn()=>$M->zz(...[],...[10,'b'=>11,'a'=>12]));
t(fn()=>(new $cc(13,14,...['zz'=>15],zz: 16))->p);
t(fn()=>$o(17,...[18,19,"\0a"=>20,'b'=>21],...[22,'r'=>23,"\0a"=>24],...new ArrayIterator([25,"\0"=>26])));
t(fn()=>$M->$zz(27,28,...new ArrayIterator([29,'b'=>30]),...gen([31])));
t(fn()=>$M->$zz(32,...[33]));
t(fn()=>$cl(...[34,'b'=>35,'a'=>36]));
t(fn()=>'C::s'(...new ArrayIterator([])));
t(fn()=>$fc(...gen(['r'=>37]),...[38],...new ArrayIterator(['zz'=>39,'r'=>40])));
t(fn()=>f(...gen([41,42,"5"=>43,'b'=>44]),...[45,'r'=>46]));
t(fn()=>(new C(47,...[48]))->p);
t(fn()=>$M->zz(...gen([49,50]),...[51,52,'r'=>53],...new ArrayIterator([54,55,"5"=>56]),zz: 57));
t(fn()=>$ff(...[58,"\0"=>59,"5"=>60]));
t(fn()=>[$o,'m'](...new ArrayIterator(['r'=>61])));
t(fn()=>$ff(62,63,...gen([64])));
t(fn()=>M::zz(65,66,...[67,68],...["a\0b"=>69,"\0"=>70],...gen([71])));
t(fn()=>$o(...[72,73],...gen([74])));
t(fn()=>$cc::s(...[],...["5"=>75],...gen([76])));
t(fn()=>[$o,'m'](...[77,78],...[79,80],...gen(["\0a"=>81,'zz'=>82])));
t(fn()=>$M->$zz(...[83,'zz'=>84],...[85,86,"5"=>87],...new ArrayIterator([88])));
t(fn()=>(new E(...[89,'zz'=>90,"a\0b"=>91],...new ArrayIterator([]),zz: 92))->p);
t(fn()=>C::s(...[93,"a\0b"=>94]));
t(fn()=>$o->$mm(...new ArrayIterator(['zz'=>95,"a\0b"=>96]),...[]));
t(fn()=>f(...[97,98]));
t(fn()=>$o->$mm(...[99],...[100,101,'zz'=>102],...[103,104,'b'=>105,"5"=>106]));
t(fn()=>$o->viaSelf(...gen([107,108,'a'=>109]),...["5"=>110],...[111,112,'b'=>113,'a'=>114],zz: 115));
t(fn()=>E::s(...gen([116,'b'=>117]),...[118]));
t(fn()=>$M->$zz(119,...gen([]),...gen([120,121])));
t(fn()=>$o->m(...[],...[122],...gen([]),zz: 123));
t(fn()=>f(...[124,125]));
t(fn()=>$cc::s(...["5"=>126,"a\0b"=>127],...gen([128,129,'a'=>130]),...new ArrayIterator([131,'b'=>132,"\0a"=>133]),zz: 134));
t(fn()=>$cc::s(...["\0"=>135],...[136,'r'=>137,"\0a"=>138]));
t(fn()=>f(139,...[140,'zz'=>141]));
t(fn()=>$o->$mm(...["a\0b"=>142],...gen([143])));
t(fn()=>$M->$zz(...gen([144,'a'=>145]),...[146,"5"=>147]));
t(fn()=>$o->m(148,...new ArrayIterator([149,150,'a'=>151]),...[152],b: 153));
t(fn()=>(new D(...[154,"a\0b"=>155],...[156,"a\0b"=>157,'b'=>158],r: 159))->p);
t(fn()=>$o->$mm(...[160,161,'zz'=>162,"a\0b"=>163]));
t(fn()=>$o->m(164,...new ArrayIterator([165,166]),...gen([167]),...new ArrayIterator([168,'zz'=>169,'a'=>170])));
t(fn()=>C::s(...[171,"a\0b"=>172,"\0"=>173],...[174,175],r: 176));
t(fn()=>$fc(...[177,'a'=>178],...['r'=>179],...[180,"\0a"=>181,'r'=>182]));
