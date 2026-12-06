<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,...$r){$this->p=['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,...$r){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,...$r){return ['a'=>$a,'r'=>$r,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>(new $cc(...new ArrayIterator([10]),...['zz'=>11],a: 12))->p);
t(fn()=>M::zz(...[13,'d'=>14],...[15,'b'=>16,'c'=>17],...[18]));
t(fn()=>$ff(...[],...['zz'=>19,'r'=>20],...['d'=>21,'zz'=>22]));
t(fn()=>$cl(...[23,'a'=>24],...[25,26,'d'=>27,'c'=>28]));
t(fn()=>$o->m(29,30,...['a'=>31],...[]));
t(fn()=>[$o,'m'](32,...[33,'a'=>34,'c'=>35],...[36,37,'c'=>38]));
t(fn()=>$fs(...[39,40],...[41,'zz'=>42],...new ArrayIterator([43,44])));
t(fn()=>(new E(...[45,'a'=>46]))->p);
t(fn()=>$ff(47,...new ArrayIterator([]),...new ArrayIterator([48,'zz'=>49])));
t(fn()=>C::s(...gen([50,51]),...[52,53],...gen(['a'=>54])));
t(fn()=>'C::s'(...[]));
t(fn()=>$cc::$ss(...new ArrayIterator([55,'zz'=>56,'a'=>57]),...new ArrayIterator([58]),...[59,'c'=>60]));
t(fn()=>(new C(...new ArrayIterator(['c'=>61,'r'=>62]),...[],...gen([63,'c'=>64])))->p);
t(fn()=>$cc::$ss(65,...[66,67,'b'=>68,'r'=>69],...[70,71,'b'=>72],...gen([73,'b'=>74,'d'=>75])));
t(fn()=>M::zz(...[76,77],zz: 78));
t(fn()=>(new E(...[79,80,'d'=>81],...[82,83],...['zz'=>84,'c'=>85]))->p);
t(fn()=>$fs(...new ArrayIterator([86]),...[87,88,'zz'=>89,'a'=>90],...[]));
t(fn()=>$o->viaSelf(...gen([91,'zz'=>92,'a'=>93]),...[94,'d'=>95,'b'=>96],...[97,'zz'=>98]));
t(fn()=>M::zz(...[99,'b'=>100,'a'=>101],...[102,103,'c'=>104,'b'=>105],a: 106));
t(fn()=>$M->zz(...[107,'b'=>108]));
t(fn()=>(new $cc(...[109,110]))->p);
t(fn()=>(new C(...['a'=>111],...[112,113],...['zz'=>114]))->p);
t(fn()=>(new C(...[115],...[116],...new ArrayIterator([117,118,'b'=>119]),a: 120))->p);
t(fn()=>M::zz(...[121,122,'d'=>123,'b'=>124],...new ArrayIterator([125,126,'r'=>127,'d'=>128]),b: 129));
t(fn()=>$o->viaSelf(...[130]));
t(fn()=>$M->zz(...['b'=>131],...[132,133]));
t(fn()=>(new E(...[134,'zz'=>135],...['d'=>136],...[137,138,'d'=>139]))->p);
t(fn()=>$o->$mm(...[140,'b'=>141]));
t(fn()=>(new $cc(...new ArrayIterator(['d'=>142,'zz'=>143]),...['a'=>144,'c'=>145]))->p);
t(fn()=>C::s(...gen([146,147,'a'=>148])));
t(fn()=>$M->$zz(...['d'=>149,'zz'=>150],...[],...[]));
t(fn()=>(new $cc(151,152,...[153,154,'r'=>155],...new ArrayIterator(['zz'=>156])))->p);
t(fn()=>M::zz(157,...[158,'a'=>159],...gen([160,'r'=>161]),...['zz'=>162,'a'=>163],d: 164));
t(fn()=>(new $cc(165,...['b'=>166,'c'=>167],...[168,'r'=>169],...[170,171,'zz'=>172]))->p);
t(fn()=>[$o,'m'](...[173,174,'a'=>175]));
t(fn()=>f(...[176,'b'=>177,'zz'=>178],...[179,180,'b'=>181,'a'=>182]));
t(fn()=>f(...new ArrayIterator([183]),...[184,185],...[186,187,'d'=>188,'c'=>189]));
t(fn()=>M::zz(...[190,191,'d'=>192]));
t(fn()=>f(193,...[],...gen([194,195])));
t(fn()=>$cc::s(...[196,197,'d'=>198,'c'=>199]));
