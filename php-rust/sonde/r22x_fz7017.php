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
t(fn()=>(new E(...[10,'d'=>11],...[12,13],...[14,15,'a'=>16],a: 17))->p);
t(fn()=>(new E(...new ArrayIterator([18]),...gen([19,20,'c'=>21]),...[22,'b'=>23]))->p);
t(fn()=>M::zz(...[24,'zz'=>25],...['r'=>26],...[27]));
t(fn()=>$fm(...[28],...[29,'b'=>30,'r'=>31],...['r'=>32,'zz'=>33]));
t(fn()=>$fc(34,...gen(['d'=>35])));
t(fn()=>(new E(36,...[37,38,'a'=>39,'zz'=>40],...[41,'c'=>42,'r'=>43]))->p);
t(fn()=>C::s(44,45,...[46,'r'=>47,'d'=>48],...[49,'c'=>50],...[51,52]));
t(fn()=>[$o,'m'](...gen([53]),...[54],...new ArrayIterator([55,'zz'=>56,'r'=>57])));
t(fn()=>$M->$zz(58,59,...['zz'=>60],...new ArrayIterator([]),...[]));
t(fn()=>(new $cc(...['zz'=>61,'b'=>62],...['a'=>63],b: 64))->p);
t(fn()=>$M->zz(...new ArrayIterator([65]),...new ArrayIterator([])));
t(fn()=>$o->viaSelf(66,67,...['zz'=>68]));
t(fn()=>$o->viaSelf(...['r'=>69],...[70,'r'=>71,'d'=>72],...[]));
t(fn()=>$fs(...[73,'c'=>74],...new ArrayIterator(['zz'=>75])));
t(fn()=>$o->viaSelf(...[76,77,'d'=>78,'r'=>79],...[80,81,'d'=>82],...[83],zz: 84));
t(fn()=>(new D(...[85,86],...['a'=>87]))->p);
t(fn()=>$o->viaSelf(...[88,89],...[],...[90,91,'c'=>92]));
t(fn()=>[$o,'m'](93,94,...['a'=>95,'c'=>96]));
t(fn()=>$cc::s(...new ArrayIterator([]),...['zz'=>97,'b'=>98]));
t(fn()=>(new $cc(...new ArrayIterator(['b'=>99,'c'=>100]),...new ArrayIterator([101,102,'zz'=>103]),d: 104))->p);
t(fn()=>(new C(...[105,106],...new ArrayIterator([107,108])))->p);
t(fn()=>[$o,'m'](...[109,110,'d'=>111],...[112,'a'=>113],...[]));
t(fn()=>$o(...[114,'zz'=>115,'d'=>116],...[117]));
t(fn()=>$o->$mm(...[118,'a'=>119,'zz'=>120]));
t(fn()=>$fc(...[121,'zz'=>122],...new ArrayIterator([123,'zz'=>124]),...[125,126,'r'=>127,'zz'=>128]));
t(fn()=>(new C(129,...gen([130]),...['b'=>131],...gen([132,'a'=>133])))->p);
t(fn()=>$o->viaSelf(...['b'=>134,'a'=>135],...new ArrayIterator([136,'c'=>137]),...[]));
t(fn()=>(new E(...gen([138,139]),...['c'=>140],b: 141))->p);
t(fn()=>$o->viaSelf(142,...[143,'c'=>144],...[],...[]));
t(fn()=>$cl(145,146,...[147]));
t(fn()=>(new $cc(...gen([148,149,'a'=>150]),...[151,152],a: 153))->p);
t(fn()=>$M->zz(...[154,155,'d'=>156],...['a'=>157,'c'=>158],...gen([159,'r'=>160])));
t(fn()=>f(...[],...[161],...[162,'b'=>163],a: 164));
t(fn()=>$o->m(165,166,...[167,168,'b'=>169,'c'=>170],...[171],r: 172));
t(fn()=>$o->m(173,...['a'=>174,'r'=>175],...[176,'zz'=>177],...['c'=>178]));
t(fn()=>$o->m(...[179,180,'a'=>181],c: 182));
t(fn()=>$cc::$ss(183,184,...gen([185,186])));
t(fn()=>(new D(187,188,...new ArrayIterator(['d'=>189]),...gen([190,191])))->p);
t(fn()=>E::s(...['c'=>192,'zz'=>193],...new ArrayIterator([]),r: 194));
t(fn()=>$fm(195,196,...[197,'zz'=>198],...[199,'zz'=>200]));
