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
t(fn()=>$o->$mm(...["a\0b"=>10,'a'=>11],...["a\0b"=>12,'zz'=>13]));
t(fn()=>(new C(14,15,...[],...[16,17]))->p);
t(fn()=>$o->$mm(...[18,19],...new ArrayIterator([20,21,'a'=>22,'b'=>23])));
t(fn()=>f(...gen(['b'=>24,"5"=>25]),...new ArrayIterator([26,27,"\0"=>28,'b'=>29]),...[30,31]));
t(fn()=>$M->zz(...[32,33,"\0a"=>34,'zz'=>35],a: 36));
t(fn()=>$o(37,38,...[39,"5"=>40],...[41],...[]));
t(fn()=>f(42,...[43,44,"\0"=>45]));
t(fn()=>$fm(...[46,'a'=>47],...new ArrayIterator(['r'=>48])));
t(fn()=>(new C(...[49],...[]))->p);
t(fn()=>$o->$mm(50,51,...gen([52,53,'b'=>54]),...[55,56]));
t(fn()=>[$o,'m'](57,58,...[59,'a'=>60,"\0"=>61],...gen([62,"\0"=>63,'a'=>64]),...[65,66,'a'=>67,"a\0b"=>68]));
t(fn()=>(new D(...new ArrayIterator([69]),...["\0a"=>70]))->p);
t(fn()=>E::s(...['b'=>71],...[72,73],...new ArrayIterator([74,75,"5"=>76]),b: 77));
t(fn()=>$fc(...[78,79],...[80,81]));
t(fn()=>(new E(...gen([82]),...[83,'b'=>84],...gen([85,86]),zz: 87))->p);
t(fn()=>f(...[88,89,"\0"=>90,'a'=>91],...gen([92,93,"\0"=>94]),...[95,96],zz: 97));
t(fn()=>$cc::s(...new ArrayIterator([]),...[98,"\0"=>99],...new ArrayIterator([100,101,"5"=>102])));
t(fn()=>E::s(103,104,...["5"=>105],...["a\0b"=>106,'zz'=>107],...['a'=>108],a: 109));
t(fn()=>M::zz(110,111,...new ArrayIterator([112,113]),...["5"=>114],...[115,116,'b'=>117],a: 118));
t(fn()=>(new $cc(...new ArrayIterator(["\0"=>119]),...new ArrayIterator([120,121,"5"=>122]),...[123,124]))->p);
t(fn()=>(new $cc(...[125,"\0a"=>126,'r'=>127],...["a\0b"=>128,'zz'=>129]))->p);
t(fn()=>$cc::$ss(130,131,...[132,133,'b'=>134]));
t(fn()=>$fm(135,...[136,'b'=>137,'r'=>138],...['b'=>139],...['r'=>140]));
t(fn()=>(new D(...[141],...gen([142]),...[143,"\0"=>144]))->p);
t(fn()=>[$o,'m'](145,...[146],...['zz'=>147]));
t(fn()=>$M->$zz(...["\0"=>148,'zz'=>149],...[150,"a\0b"=>151,'a'=>152],...[153,154,"a\0b"=>155,'r'=>156]));
t(fn()=>$cl(157,...[158,159,'zz'=>160,'b'=>161],...["5"=>162,"\0"=>163]));
t(fn()=>[$o,'m'](...[164,165,"\0"=>166,'zz'=>167],...gen([168,'a'=>169]),...[]));
t(fn()=>$fm(...[],...[170,171,'a'=>172,"\0"=>173],...[174,175,'r'=>176]));
t(fn()=>$fc(...gen([177,178,"\0a"=>179,'b'=>180])));
t(fn()=>$cl(...[181,182,'a'=>183],...[184],...['r'=>185,"\0a"=>186]));
t(fn()=>$o(...[187,'r'=>188,'b'=>189]));
t(fn()=>$o->viaSelf(...['a'=>190]));
t(fn()=>$cc::s(...[191,"\0"=>192,'b'=>193],...gen([194,195,'r'=>196,'a'=>197])));
t(fn()=>(new E(...[198],...['a'=>199,"a\0b"=>200]))->p);
t(fn()=>$fm(...gen(['b'=>201,'a'=>202]),...[],...[203]));
t(fn()=>$cc::s(...[204,"\0a"=>205]));
t(fn()=>$fc(...new ArrayIterator([]),...new ArrayIterator([206,207])));
t(fn()=>$fm(...gen([208,209,"\0"=>210]),...['r'=>211],...[]));
t(fn()=>$ff(...[],...[212,"\0"=>213,"5"=>214],...[215]));
