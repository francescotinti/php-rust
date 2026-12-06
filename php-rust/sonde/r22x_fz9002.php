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
t(fn()=>$o->m(...[10,"\0a"=>11,"a\0b"=>12],...[13,14,"5"=>15,'b'=>16],...[]));
t(fn()=>E::s(17,...gen([18,19]),...gen([20,21,"\0"=>22,'b'=>23]),r: 24));
t(fn()=>(new C(...[]))->p);
t(fn()=>$cc::$ss(...["\0a"=>25],...gen([26,27])));
t(fn()=>E::s(...new ArrayIterator([28])));
t(fn()=>$fc(...[29],...[30],...[31,32,'r'=>33]));
t(fn()=>$cc::s(34,35,...[36],...['a'=>37,"\0a"=>38],zz: 39));
t(fn()=>'C::s'(...[40,'a'=>41]));
t(fn()=>$ff(...[42,'zz'=>43]));
t(fn()=>$cc::$ss(...[],...["5"=>44,'b'=>45],...gen([46,47,'a'=>48])));
t(fn()=>$cc::$ss(...[49,'r'=>50,"a\0b"=>51],...[52,'zz'=>53],...[54,'zz'=>55]));
t(fn()=>$o(...new ArrayIterator([56,'b'=>57]),...[58,59,'r'=>60]));
t(fn()=>$o->viaSelf(61,...gen([]),...[62],...["a\0b"=>63]));
t(fn()=>$fc(...[64,65,'a'=>66],...gen([67,68,"5"=>69])));
t(fn()=>$ff(...['a'=>70],...gen([]),...[]));
t(fn()=>$cc::s(...new ArrayIterator(['r'=>71]),...[72,"\0a"=>73]));
t(fn()=>$o->$mm(74,75,...gen([76,77]),...[78,'b'=>79]));
t(fn()=>'C::s'(...[80,81,'r'=>82,'a'=>83],...new ArrayIterator([84])));
t(fn()=>$M->zz(...[85,86],...[87,88,"a\0b"=>89,'b'=>90],r: 91));
t(fn()=>$o->m(...[92,'b'=>93],a: 94));
t(fn()=>$o->viaSelf(95,...[96,97,'a'=>98],...['r'=>99,"\0"=>100],...[101,102,'zz'=>103]));
t(fn()=>$o->m(...[104,'b'=>105],...gen([106])));
t(fn()=>$cc::s(...["a\0b"=>107],...[]));
t(fn()=>E::s(...gen([108,109,'r'=>110,'zz'=>111]),...[112,113],...[114,115,'r'=>116],b: 117));
t(fn()=>'C::s'(118,...gen(["\0a"=>119]),...[120,121],...[122,"a\0b"=>123]));
t(fn()=>M::zz(...["\0"=>124],...[],...new ArrayIterator([])));
t(fn()=>(new E(...[],...[],...[125,"\0"=>126],r: 127))->p);
t(fn()=>(new $cc(...['a'=>128],...gen([129,130]),...[131,132]))->p);
t(fn()=>C::s(...[133],...['zz'=>134]));
t(fn()=>(new D(...[135],...new ArrayIterator([136,137,'zz'=>138,"\0"=>139]),...[140,'a'=>141]))->p);
t(fn()=>$o->$mm(...gen([142]),...new ArrayIterator([143,"a\0b"=>144]),...[145,"\0a"=>146]));
t(fn()=>$cl(...[147,148,'a'=>149,'b'=>150],...[],...['r'=>151]));
t(fn()=>(new D(...[152,"\0"=>153]))->p);
t(fn()=>$o->m(...[],...[154,155,'r'=>156],...gen([157,"\0a"=>158])));
t(fn()=>$cc::s(...["\0a"=>159],zz: 160));
t(fn()=>$fs(...gen([161,162]),...[163,"\0"=>164,"5"=>165],...[166,167,"\0a"=>168,"5"=>169]));
t(fn()=>(new C(...[170,'r'=>171,"\0a"=>172],...[173],...[]))->p);
t(fn()=>(new C(...["\0"=>174]))->p);
t(fn()=>[$o,'m'](...[175,176,"\0"=>177,'r'=>178]));
t(fn()=>'C::s'(...[179,'b'=>180,'r'=>181],...[182,183,'a'=>184],...[185,186,"\0a"=>187]));
