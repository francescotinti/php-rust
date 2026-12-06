<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,$b=2,$c=3,$d=4){$this->p=['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,$b=2,$c=3,$d=4){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,$b=2,$c=3,$d=4){return ['a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>$cc::s(...new ArrayIterator([10,11,"\0a"=>12]),...gen(['a'=>13])));
t(fn()=>$cc::s(...[14,'b'=>15,"\0"=>16],b: 17));
t(fn()=>C::s(...[18,19,"\0a"=>20],zz: 21));
t(fn()=>$fc(22,...new ArrayIterator(["\0a"=>23,"5"=>24])));
t(fn()=>$M->zz(...[],...['r'=>25,'a'=>26]));
t(fn()=>$cl(...[27],...[28,"5"=>29,'a'=>30],...["\0"=>31]));
t(fn()=>$o(32,33,...new ArrayIterator([34,35,'zz'=>36,"a\0b"=>37]),...['zz'=>38],...['a'=>39,'b'=>40]));
t(fn()=>'C::s'(...[41,"a\0b"=>42],...["5"=>43,'a'=>44],...[]));
t(fn()=>$fm(...gen(['r'=>45,'b'=>46]),...[47,48]));
t(fn()=>(new E(49,50,...new ArrayIterator([51,52]),...[],...[53,'zz'=>54,"\0a"=>55]))->p);
t(fn()=>$o->$mm(56,57,...[58,59,'r'=>60],...[61,62],...["\0a"=>63]));
t(fn()=>$o->viaSelf(64,...[65,'r'=>66],...[67,'r'=>68,'zz'=>69]));
t(fn()=>$fm(...[70,'a'=>71],...gen([72,73,'a'=>74])));
t(fn()=>$cc::$ss(...[75],...gen(['r'=>76])));
t(fn()=>E::s(77,...new ArrayIterator([78,'a'=>79]),...[80,81,"\0a"=>82]));
t(fn()=>$o->viaSelf(...[83,84,'a'=>85]));
t(fn()=>$fm(86,...[87,'zz'=>88,"a\0b"=>89]));
t(fn()=>$ff(...new ArrayIterator([90,"\0"=>91]),...[92,93,'r'=>94],...new ArrayIterator([95,96,'zz'=>97,"\0"=>98])));
t(fn()=>$o->viaSelf(...[99]));
t(fn()=>C::s(...[100]));
t(fn()=>$o->viaSelf(101,102,...[103,'a'=>104,"a\0b"=>105]));
t(fn()=>'C::s'(...[106,107]));
t(fn()=>(new E(...['zz'=>108],...[109,110,"\0"=>111,"a\0b"=>112]))->p);
t(fn()=>$ff(...[]));
t(fn()=>(new E(113,114,...gen(['r'=>115]),...gen([116,117,"\0"=>118,'a'=>119])))->p);
t(fn()=>(new E(...['b'=>120,"\0"=>121]))->p);
t(fn()=>C::s(...["\0a"=>122],...[123,124,"\0"=>125],...[]));
t(fn()=>M::zz(126,...[127,128,'a'=>129,"\0a"=>130]));
t(fn()=>$M->$zz(...[131,132,'zz'=>133]));
t(fn()=>$o->viaSelf(...new ArrayIterator(["a\0b"=>134,"\0a"=>135]),...['r'=>136,'zz'=>137],...[138,'zz'=>139],r: 140));
t(fn()=>$ff(...['a'=>141]));
t(fn()=>$cl(142,...[143,144,"\0"=>145,'b'=>146],...gen([147]),...[148,149]));
t(fn()=>$fc(...new ArrayIterator([150,'b'=>151]),...[152,"\0"=>153,"a\0b"=>154]));
t(fn()=>$cl(155,156,...gen([157])));
t(fn()=>$o->viaSelf(...[158,159],...[160,'r'=>161],...[162,"\0a"=>163]));
t(fn()=>$cl(...new ArrayIterator([164,165,"\0a"=>166,'b'=>167]),...new ArrayIterator([])));
t(fn()=>$fm(168,169,...new ArrayIterator([170]),...['zz'=>171,"\0"=>172]));
t(fn()=>M::zz(...new ArrayIterator(["\0"=>173,'zz'=>174]),...new ArrayIterator(['b'=>175]),...new ArrayIterator([176,'r'=>177]),a: 178));
t(fn()=>$fc(...gen([179,180,"5"=>181])));
t(fn()=>$o->viaSelf(...[182,183],...gen([184,185,'b'=>186]),...[187,188]));
