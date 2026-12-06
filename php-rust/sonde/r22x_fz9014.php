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
t(fn()=>$fc(...[10,11,"\0a"=>12],...[13,14,'a'=>15,"\0"=>16],...[17]));
t(fn()=>M::zz(...new ArrayIterator(['a'=>18,"\0a"=>19])));
t(fn()=>$o->m(20,21,...["a\0b"=>22]));
t(fn()=>$o->m(...["5"=>23,"a\0b"=>24],...[25,26],...[27,28,'b'=>29,"a\0b"=>30],zz: 31));
t(fn()=>(new D(...["5"=>32,"\0"=>33],...[34,35,'b'=>36,"\0a"=>37]))->p);
t(fn()=>$cc::s(...[38,39,"5"=>40],...[41,42],...[43,"5"=>44]));
t(fn()=>(new $cc(...[45,'zz'=>46,"5"=>47],...new ArrayIterator([48,49,"a\0b"=>50,'b'=>51])))->p);
t(fn()=>(new E(...[52,"\0"=>53,'r'=>54],...["\0"=>55,"5"=>56]))->p);
t(fn()=>$ff(...gen([57,58])));
t(fn()=>$M->$zz(59,60,...new ArrayIterator([61,62,'r'=>63,"5"=>64]),...[65,'zz'=>66,"\0a"=>67]));
t(fn()=>'C::s'(...[68,'b'=>69,"5"=>70],...[71],...[72,73,"\0a"=>74,'zz'=>75]));
t(fn()=>(new $cc(...['r'=>76,"a\0b"=>77],zz: 78))->p);
t(fn()=>$ff(...gen([79,80,"\0a"=>81]),...new ArrayIterator(['zz'=>82])));
t(fn()=>(new $cc(...new ArrayIterator([83,84,"\0a"=>85])))->p);
t(fn()=>$cc::$ss(...[86,87,'r'=>88,'b'=>89],...new ArrayIterator([90,91])));
t(fn()=>$M->$zz(...gen(["a\0b"=>92])));
t(fn()=>$fc(...["5"=>93],...[94,95,"5"=>96],...[97]));
t(fn()=>$ff(...[98],...['zz'=>99,"\0"=>100]));
t(fn()=>$cc::$ss(101,102,...[],...[103,"a\0b"=>104,'zz'=>105],...[106,107]));
t(fn()=>(new $cc(...gen([108,"5"=>109,"\0a"=>110]),...[111,"a\0b"=>112],...[],b: 113))->p);
t(fn()=>(new $cc(...[114]))->p);
t(fn()=>(new C(...[115,116,"a\0b"=>117],...gen([118]),...gen([119,"5"=>120,'a'=>121])))->p);
t(fn()=>$M->$zz(122,123,...gen([124,125,"5"=>126])));
t(fn()=>$ff(...gen([127]),...[128,129]));
t(fn()=>$M->zz(...[130,131,'r'=>132,'zz'=>133]));
t(fn()=>(new E(...gen([]),...['zz'=>134],a: 135))->p);
t(fn()=>(new D(...[136,137,"a\0b"=>138],...[139,140],...gen([141]),r: 142))->p);
t(fn()=>(new $cc(...[143,144,'r'=>145],...[146,147,"5"=>148],...new ArrayIterator([149,150,'r'=>151])))->p);
t(fn()=>$cl(152,153,...['r'=>154]));
t(fn()=>$cc::s(...['b'=>155,'r'=>156],...[157,"\0"=>158,"\0a"=>159],...['zz'=>160],a: 161));
t(fn()=>$o->$mm(...["\0a"=>162],...gen([163,164,'b'=>165,"a\0b"=>166])));
t(fn()=>$o->$mm(...[167,"5"=>168,"\0"=>169]));
t(fn()=>C::s(...['a'=>170],...new ArrayIterator([171,"\0"=>172]),...['zz'=>173],zz: 174));
t(fn()=>$ff(175,176,...gen([177,'a'=>178]),...[179,'a'=>180],...gen(["\0"=>181,'b'=>182])));
t(fn()=>(new $cc(...new ArrayIterator(['a'=>183,"\0"=>184]),...[185,186,'r'=>187],r: 188))->p);
t(fn()=>$fs(...[189,'r'=>190,"a\0b"=>191],...new ArrayIterator(['r'=>192]),...[]));
t(fn()=>$o(...["a\0b"=>193,"5"=>194],...[195,196,'a'=>197,"5"=>198]));
t(fn()=>[$o,'m'](...[199],...[200,"5"=>201]));
t(fn()=>(new C(...new ArrayIterator([202,'a'=>203])))->p);
t(fn()=>M::zz(...gen([204,"\0"=>205]),...[206,207,"a\0b"=>208],...gen([209,210])));
