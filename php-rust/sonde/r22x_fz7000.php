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
t(fn()=>(new D(...[10,11,'zz'=>12]))->p);
t(fn()=>(new E(...[13,'zz'=>14],...['r'=>15,'c'=>16],...['a'=>17]))->p);
t(fn()=>$fm(18,...['d'=>19],...['d'=>20]));
t(fn()=>M::zz(21,...new ArrayIterator([22,'r'=>23,'zz'=>24]),...[],...new ArrayIterator(['d'=>25]),zz: 26));
t(fn()=>$ff(...gen([27,'b'=>28])));
t(fn()=>E::s(...[],...[29,'r'=>30,'c'=>31],...[32,'zz'=>33]));
t(fn()=>$o->m(...[34],...[35],b: 36));
t(fn()=>$o->$mm(37,...[38,39,'b'=>40]));
t(fn()=>$fc(...gen([41,42,'zz'=>43]),...gen(['zz'=>44,'r'=>45])));
t(fn()=>$fs(46,47,...[48,49,'b'=>50,'r'=>51],...gen([52,'d'=>53,'c'=>54]),...new ArrayIterator([55,56,'a'=>57,'d'=>58])));
t(fn()=>$o->$mm(59,60,...gen([61,62,'r'=>63]),...[64,'c'=>65],...[]));
t(fn()=>$M->zz(...[66,67,'c'=>68,'r'=>69]));
t(fn()=>(new D(...[70,71,'a'=>72],...new ArrayIterator([73,74])))->p);
t(fn()=>$o->viaSelf(75,76,...new ArrayIterator([77,'d'=>78,'c'=>79]),...gen(['r'=>80]),c: 81));
t(fn()=>(new C(82,83,...['zz'=>84],...gen([85,'d'=>86,'c'=>87]),...['b'=>88]))->p);
t(fn()=>$ff(89,90,...[],...[91,92,'a'=>93],...[94,'b'=>95]));
t(fn()=>$o(...new ArrayIterator([96,'c'=>97]),...[98,99],...[100,101,'r'=>102]));
t(fn()=>$o->$mm(...new ArrayIterator(['a'=>103,'r'=>104])));
t(fn()=>(new D(...['c'=>105,'b'=>106],...new ArrayIterator([107,108,'b'=>109,'a'=>110]),c: 111))->p);
t(fn()=>$fm(...[112,'r'=>113,'b'=>114],...[115,116,'a'=>117,'zz'=>118],...[119]));
t(fn()=>$M->zz(120,121,...[122,123,'d'=>124],...[]));
t(fn()=>$o->m(125,...new ArrayIterator([126,127,'a'=>128])));
t(fn()=>$cl(...new ArrayIterator([129,'zz'=>130]),...[131],...gen(['c'=>132,'d'=>133])));
t(fn()=>$fc(...new ArrayIterator(['zz'=>134]),...gen([135,136,'c'=>137]),...gen(['zz'=>138,'a'=>139])));
t(fn()=>$o->$mm(...[140,141,'a'=>142,'r'=>143],...new ArrayIterator([144,145,'zz'=>146,'a'=>147]),...new ArrayIterator([148,149,'c'=>150])));
t(fn()=>'C::s'(151,152,...gen([153,'a'=>154,'b'=>155]),...[],...[156,'zz'=>157]));
t(fn()=>$ff(...gen([158,159]),...[160,161],...new ArrayIterator(['d'=>162,'a'=>163])));
t(fn()=>$cc::s(...[164,165],zz: 166));
t(fn()=>C::s(...new ArrayIterator([167]),r: 168));
t(fn()=>$cc::$ss(169,170,...[171],...['r'=>172,'a'=>173]));
t(fn()=>(new $cc(...[],...new ArrayIterator(['r'=>174]),...new ArrayIterator([175,'c'=>176])))->p);
t(fn()=>$o->$mm(...[177,178],...[179,'zz'=>180],...[181,182,'a'=>183]));
t(fn()=>$o(...[184,'zz'=>185],...new ArrayIterator(['c'=>186]),...['d'=>187,'b'=>188]));
t(fn()=>(new C(189,190,...[191,192]))->p);
t(fn()=>C::s(...gen([193,194,'d'=>195]),...['c'=>196],...[]));
t(fn()=>[$o,'m'](197,198,...[199,200]));
t(fn()=>M::zz(...gen([201,202,'r'=>203]),...[204,'r'=>205,'d'=>206],r: 207));
t(fn()=>$cc::$ss(...[],...gen(['a'=>208]),...[209,210]));
t(fn()=>C::s(...[211,212,'b'=>213,'c'=>214],...new ArrayIterator(['d'=>215,'c'=>216]),...[217,218]));
t(fn()=>E::s(...[219,'d'=>220,'r'=>221],...gen(['r'=>222])));
