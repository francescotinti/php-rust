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
t(fn()=>(new E(...['d'=>10,'a'=>11],...gen([12,'d'=>13])))->p);
t(fn()=>$cc::$ss(...gen([]),...['zz'=>14,'c'=>15],...gen([16])));
t(fn()=>$cc::s(...[17,'b'=>18,'c'=>19]));
t(fn()=>$ff(...[20,21,'b'=>22],...gen([23,24,'r'=>25,'d'=>26]),...[27,'d'=>28,'r'=>29]));
t(fn()=>(new C(...[30,'c'=>31],...[32,33,'r'=>34],...['b'=>35],a: 36))->p);
t(fn()=>C::s(37,...[38,39,'zz'=>40],...[41,'a'=>42]));
t(fn()=>$fs(43,...[44,45]));
t(fn()=>E::s(46,...[47],...[48]));
t(fn()=>$fc(...[49,50]));
t(fn()=>$o->viaSelf(51,52,...gen(['b'=>53,'r'=>54])));
t(fn()=>M::zz(55,...['a'=>56],...gen(['d'=>57,'r'=>58]),...new ArrayIterator([])));
t(fn()=>$fc(...gen([59]),...gen([60,61])));
t(fn()=>(new E(62,63,...[64],...[65,'c'=>66],d: 67))->p);
t(fn()=>$fm(...gen([68,69,'c'=>70,'a'=>71])));
t(fn()=>(new C(...[],zz: 72))->p);
t(fn()=>$o->m(73,...['c'=>74],...[75,76,'a'=>77,'c'=>78],...[]));
t(fn()=>M::zz(...new ArrayIterator([79])));
t(fn()=>(new E(80,...[81,82,'r'=>83],r: 84))->p);
t(fn()=>(new $cc(...[85,'a'=>86]))->p);
t(fn()=>$ff(...[87,88],...new ArrayIterator([89,'d'=>90,'b'=>91]),...new ArrayIterator(['b'=>92,'c'=>93])));
t(fn()=>(new C(94,95,...gen([96,97]),...['b'=>98],...gen(['a'=>99]),b: 100))->p);
t(fn()=>$M->$zz(...['b'=>101],...[102,103]));
t(fn()=>(new $cc(...[104,105],a: 106))->p);
t(fn()=>$o->$mm(...[107,'b'=>108],...[109,110,'zz'=>111,'b'=>112]));
t(fn()=>[$o,'m'](...[113,114,'zz'=>115]));
t(fn()=>E::s(...[116,'zz'=>117],...['b'=>118,'a'=>119]));
t(fn()=>$o->viaSelf(120,121,...[122,123,'a'=>124,'b'=>125],...['r'=>126,'a'=>127],...[128,129,'a'=>130]));
t(fn()=>$M->zz(131,...['zz'=>132,'d'=>133],d: 134));
t(fn()=>$fm(...[135,136,'b'=>137,'zz'=>138]));
t(fn()=>$cc::s(...gen([139,'zz'=>140,'c'=>141]),...[142],...['d'=>143,'c'=>144],d: 145));
t(fn()=>$cl(146,147,...[148],...gen([]),...[]));
t(fn()=>$ff(...new ArrayIterator(['b'=>149,'a'=>150])));
t(fn()=>[$o,'m'](151,152,...[153,'c'=>154,'zz'=>155],...[156,157,'b'=>158]));
t(fn()=>E::s(...[159,160,'a'=>161,'d'=>162],...new ArrayIterator([163,164,'d'=>165,'b'=>166]),...[167,168,'c'=>169,'zz'=>170]));
t(fn()=>C::s(...[171,'d'=>172]));
t(fn()=>$M->$zz(...[],...new ArrayIterator(['b'=>173]),...[]));
t(fn()=>(new $cc(174,175,...gen([176,177,'zz'=>178]),...new ArrayIterator([179])))->p);
t(fn()=>$o(...new ArrayIterator([180,181,'d'=>182,'r'=>183]),...new ArrayIterator([184,185,'a'=>186,'c'=>187]),...[188]));
t(fn()=>$o->viaSelf(...gen([189,190,'a'=>191]),...[192,193,'r'=>194],...[195,'a'=>196,'r'=>197]));
t(fn()=>$fs(...[198],...[199,'c'=>200,'r'=>201]));
