<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
function f($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
function gen($a){foreach($a as $k=>$v)yield $k=>$v;}
class C{public $p; function __construct($a=1,$b){$this->p=['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function m($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} static function s($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];} function __invoke($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];}
 function viaSelf(...$x){return self::s(...$x);} }
class D extends C{function __construct(...$x){parent::__construct(...$x);} function m($a=1,$b){return ['par'=>parent::m(...func_get_args())];} }
class M{function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
class E extends C{}
$o=(new ReflectionClass('C'))->newInstanceWithoutConstructor();$mm='m';$cc='C';$ss='s';$ff='f';$cl=function($a=1,$b){return ['a'=>$a,'b'=>$b,'n'=>func_num_args(),'g'=>func_get_args()];};$fc=f(...);$fm=$o->m(...);$fs=C::s(...);$M=new M;$zz='zz';
t(fn()=>(new C(...[10],...[11,12,'a'=>13],...[],d: 14))->p);
t(fn()=>$o(...new ArrayIterator([15,16,'b'=>17]),...['r'=>18,'zz'=>19],...[20,'a'=>21]));
t(fn()=>$M->$zz(...[22,'b'=>23]));
t(fn()=>$M->$zz(...gen([24,25,'zz'=>26,'r'=>27])));
t(fn()=>C::s(...new ArrayIterator([28,'r'=>29])));
t(fn()=>$o->viaSelf(...gen([30]),...new ArrayIterator(['zz'=>31,'a'=>32])));
t(fn()=>f(33,34,...[35,'d'=>36],...[],...gen([37,38,'c'=>39,'zz'=>40])));
t(fn()=>$cl(...new ArrayIterator([41,42,'c'=>43,'b'=>44])));
t(fn()=>$fs(...[45,'d'=>46],...[47,'b'=>48],...['c'=>49]));
t(fn()=>$M->zz(...[50,'d'=>51],...[52,53,'c'=>54]));
t(fn()=>M::zz(55,56,...[57,'b'=>58],...[59],c: 60));
t(fn()=>$cc::$ss(...gen([61])));
t(fn()=>M::zz(62,...[63,'r'=>64],...[65,'b'=>66],...[67,'zz'=>68],zz: 69));
t(fn()=>(new E(...['r'=>70,'c'=>71],...new ArrayIterator([72,73,'d'=>74]),...[75,76,'c'=>77]))->p);
t(fn()=>$cc::s(...[78,'zz'=>79,'c'=>80],...[81,82,'c'=>83,'d'=>84]));
t(fn()=>f(85,86,...gen(['b'=>87]),...gen([88,'zz'=>89,'a'=>90])));
t(fn()=>f(...[91,92,'zz'=>93]));
t(fn()=>'C::s'(...[],...[]));
t(fn()=>$M->zz(94,...[95,'r'=>96]));
t(fn()=>(new E(...[97,'zz'=>98],...[99,100],...gen(['b'=>101,'a'=>102]),a: 103))->p);
t(fn()=>$cc::s(...[104,'d'=>105],...[106]));
t(fn()=>M::zz(107,...[108,109],...[110,111,'zz'=>112],...gen([113])));
t(fn()=>$o->viaSelf(...new ArrayIterator([114,115,'d'=>116])));
t(fn()=>'C::s'(117,118,...[119,120]));
t(fn()=>(new $cc(...[],...new ArrayIterator(['c'=>121,'b'=>122])))->p);
t(fn()=>E::s(123,124,...[]));
t(fn()=>$o(...[125,'zz'=>126,'c'=>127]));
t(fn()=>$fs(...new ArrayIterator([128,'c'=>129,'zz'=>130]),...[131],...[132,'c'=>133,'zz'=>134]));
t(fn()=>$o(...new ArrayIterator([135,136,'c'=>137,'zz'=>138]),...gen(['zz'=>139,'a'=>140])));
t(fn()=>$o->m(141,142,...[143],...['c'=>144],...[145,'a'=>146],a: 147));
t(fn()=>C::s(...new ArrayIterator([148])));
t(fn()=>[$o,'m'](149,...new ArrayIterator([150,151,'r'=>152])));
t(fn()=>(new D(153,...[154],...gen(['a'=>155]),...[156,157]))->p);
t(fn()=>$o(158,159,...[160,'a'=>161],...gen([162,'zz'=>163])));
t(fn()=>(new D(164,...['r'=>165,'d'=>166],...[],...[167,'b'=>168,'a'=>169]))->p);
t(fn()=>E::s(...[170]));
t(fn()=>$M->$zz(171,...[172,173,'d'=>174,'c'=>175],...new ArrayIterator([176,177])));
t(fn()=>f(178,179,...[180,181,'d'=>182],...gen([183,184]),...[]));
t(fn()=>$ff(...gen([185,'r'=>186])));
t(fn()=>$o(187,188,...[189,190,'d'=>191]));
