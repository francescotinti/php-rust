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
t(fn()=>$ff(...[],...new ArrayIterator([10,11]),...new ArrayIterator([12,'b'=>13])));
t(fn()=>$cl(...[14],...[15],...[]));
t(fn()=>C::s(...["\0a"=>16],...['r'=>17,"a\0b"=>18],...[19,20,"5"=>21,'b'=>22],a: 23));
t(fn()=>(new C(...new ArrayIterator(["\0a"=>24])))->p);
t(fn()=>$o->$mm(...[],...[25,'b'=>26]));
t(fn()=>[$o,'m'](27,28,...[]));
t(fn()=>C::s(29,30,...[31,32,'a'=>33]));
t(fn()=>$M->zz(...[34],...[35,36,"\0"=>37,'b'=>38]));
t(fn()=>$M->zz(...[],...[],r: 39));
t(fn()=>$cc::s(...[40,41,"\0"=>42,'a'=>43]));
t(fn()=>(new C(...[],...gen([44,45,"a\0b"=>46]),...[47,48,'r'=>49],b: 50))->p);
t(fn()=>(new $cc(51,52,...[53,54,"a\0b"=>55,'zz'=>56]))->p);
t(fn()=>$cl(...gen([57]),...['zz'=>58]));
t(fn()=>E::s(...[59],...["5"=>60,"\0a"=>61],...[62,63,'r'=>64,"\0"=>65]));
t(fn()=>[$o,'m'](...[],...[66,67,"\0"=>68,'b'=>69]));
t(fn()=>(new C(70,...new ArrayIterator([71,72,"\0a"=>73]),...[74],...gen([75,76,"\0a"=>77]),b: 78))->p);
t(fn()=>f(...gen([79,'zz'=>80]),...new ArrayIterator([81,"\0a"=>82,"\0"=>83])));
t(fn()=>$cc::s(...[84,85,'a'=>86],...new ArrayIterator([87,"\0a"=>88,'zz'=>89]),...[90,'b'=>91,"5"=>92]));
t(fn()=>(new C(...['zz'=>93],...new ArrayIterator(["\0a"=>94])))->p);
t(fn()=>(new C(...gen(["\0a"=>95,"a\0b"=>96])))->p);
t(fn()=>(new D(...new ArrayIterator([97,"\0"=>98]),...gen(['zz'=>99,'r'=>100]),...[101,"5"=>102]))->p);
t(fn()=>(new D(...["\0"=>103],...[]))->p);
t(fn()=>$o(104,...[105,106]));
t(fn()=>$fc(...[107,108,"5"=>109,'r'=>110],...[111,112]));
t(fn()=>(new E(113,...[114],zz: 115))->p);
t(fn()=>$cl(116,117,...gen([])));
t(fn()=>(new E(118,119,...[120,121,"a\0b"=>122,'r'=>123],...[124],...[125,126,'r'=>127,'b'=>128],a: 129))->p);
t(fn()=>$cl(130,...[131,"\0"=>132],...[133,"\0a"=>134]));
t(fn()=>$fs(...new ArrayIterator([135,136,"\0"=>137,"\0a"=>138]),...gen([139]),...[140,141,"a\0b"=>142,'a'=>143]));
t(fn()=>$M->$zz(...[144],...[145,146,'r'=>147,"a\0b"=>148],...["\0"=>149,'a'=>150]));
t(fn()=>(new D(151,...gen(["5"=>152])))->p);
t(fn()=>M::zz(153,154,...[155],...['b'=>156],...[157]));
t(fn()=>(new $cc(...[158,159,"\0"=>160,"a\0b"=>161],...new ArrayIterator([162,163,'r'=>164]),...[165,"\0a"=>166,'b'=>167]))->p);
t(fn()=>C::s(...new ArrayIterator([168,169]),...[170,171,"\0"=>172],...[173,"a\0b"=>174]));
t(fn()=>$cl(...[175,176],...[177,178],...['zz'=>179]));
t(fn()=>E::s(...[180,181],...[182,183,"a\0b"=>184,'b'=>185],b: 186));
t(fn()=>(new $cc(...[187,188,'b'=>189,'r'=>190]))->p);
t(fn()=>$o(191,192,...["\0"=>193],...[194,195],...[196,197,"\0"=>198]));
t(fn()=>$cc::$ss(...['zz'=>199],...['r'=>200,'b'=>201],...gen(['zz'=>202,'r'=>203])));
t(fn()=>$cl(...[],...[204],...gen([205,206])));
