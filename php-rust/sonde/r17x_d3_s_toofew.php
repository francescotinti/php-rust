<?php declare(strict_types=1);
$GLOBALS['W']=[];
set_error_handler(function($n,$s,$f,$l){$GLOBALS['W'][]=$n.':'.$s.'@'.$l;return true;});
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_string($k)?$k.'=>':'').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;$GLOBALS['W']=[];try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' T['.tr($e).']';}echo "#$n ",$r,$GLOBALS['W']?' | '.implode(' ; ',$GLOBALS['W']):'',"\n";}
function f($a,$b){return [$a,$b];}
function fv($a,$b,...$r){return [$a,$b,$r];}
function ft(int $a,string $b,$c=3){return [$a,$b,$c];}
function fo($a=1,$b){return [$a,$b];}
function fg($a,$b){yield $a;yield $b;}
function fr(&$a,$b){return [$a,$b];}
class M{function m($a,$b){return [$a,$b];} static function s($a,$b){return [$a,$b];} function __invoke($a,$b){return [$a,$b];} function g($a,$b){yield $a;} function __construct($p=0,$q=0){}}
$GLOBALS["cl"]=function($a,$b){return [$a,$b];};
class B{public $z=9;}
$arr=[3,1,2];
t(fn()=>array_map('f',[1]));
t(fn()=>array_map('f',[]));
t(fn()=>array_map('f',['a'=>1]));
t(fn()=>array_map('f',['b'=>1]));
t(fn()=>array_map('f',[1,'c'=>2]));
t(fn()=>array_map('fv',[1]));
t(fn()=>array_map('fv',[]));
t(fn()=>array_map('fv',['a'=>1]));
t(fn()=>array_map('fv',['b'=>1]));
t(fn()=>array_map('fv',[1,'c'=>2]));
t(fn()=>array_map('ft',[1]));
t(fn()=>array_map('ft',[]));
t(fn()=>array_map('ft',['a'=>1]));
t(fn()=>array_map('ft',['b'=>1]));
t(fn()=>array_map('ft',[1,'c'=>2]));
t(fn()=>array_map('fo',[1]));
t(fn()=>array_map('fo',[]));
t(fn()=>array_map('fo',['a'=>1]));
t(fn()=>array_map('fo',['b'=>1]));
t(fn()=>array_map('fo',[1,'c'=>2]));
t(fn()=>array_map('fg',[1]));
t(fn()=>array_map('fg',[]));
t(fn()=>array_map('fg',['a'=>1]));
t(fn()=>array_map('fg',['b'=>1]));
t(fn()=>array_map('fg',[1,'c'=>2]));
t(fn()=>array_map('fr',[1]));
t(fn()=>array_map('fr',[]));
t(fn()=>array_map('fr',['a'=>1]));
t(fn()=>array_map('fr',['b'=>1]));
t(fn()=>array_map('fr',[1,'c'=>2]));
t(fn()=>array_map([new M,'m'],[1]));
t(fn()=>array_map([new M,'m'],[]));
t(fn()=>array_map([new M,'m'],['a'=>1]));
t(fn()=>array_map([new M,'m'],['b'=>1]));
t(fn()=>array_map([new M,'m'],[1,'c'=>2]));
t(fn()=>array_map('M::s',[1]));
t(fn()=>array_map('M::s',[]));
t(fn()=>array_map('M::s',['a'=>1]));
t(fn()=>array_map('M::s',['b'=>1]));
t(fn()=>array_map('M::s',[1,'c'=>2]));
t(fn()=>array_map(['M','s'],[1]));
t(fn()=>array_map(['M','s'],[]));
t(fn()=>array_map(['M','s'],['a'=>1]));
t(fn()=>array_map(['M','s'],['b'=>1]));
t(fn()=>array_map(['M','s'],[1,'c'=>2]));
t(fn()=>array_map(new M,[1]));
t(fn()=>array_map(new M,[]));
t(fn()=>array_map(new M,['a'=>1]));
t(fn()=>array_map(new M,['b'=>1]));
t(fn()=>array_map(new M,[1,'c'=>2]));
t(fn()=>array_map([new M,'g'],[1]));
t(fn()=>array_map([new M,'g'],[]));
t(fn()=>array_map([new M,'g'],['a'=>1]));
t(fn()=>array_map([new M,'g'],['b'=>1]));
t(fn()=>array_map([new M,'g'],[1,'c'=>2]));
t(fn()=>array_map($GLOBALS['cl'],[1]));
t(fn()=>array_map($GLOBALS['cl'],[]));
t(fn()=>array_map($GLOBALS['cl'],['a'=>1]));
t(fn()=>array_map($GLOBALS['cl'],['b'=>1]));
t(fn()=>array_map($GLOBALS['cl'],[1,'c'=>2]));
t(fn()=>array_map(f(...),[1]));
t(fn()=>array_map(f(...),[]));
t(fn()=>array_map(f(...),['a'=>1]));
t(fn()=>array_map(f(...),['b'=>1]));
t(fn()=>array_map(f(...),[1,'c'=>2]));
t(fn()=>array_map((new M)->m(...),[1]));
t(fn()=>array_map((new M)->m(...),[]));
t(fn()=>array_map((new M)->m(...),['a'=>1]));
t(fn()=>array_map((new M)->m(...),['b'=>1]));
t(fn()=>array_map((new M)->m(...),[1,'c'=>2]));
t(fn()=>array_map(M::s(...),[1]));
t(fn()=>array_map(M::s(...),[]));
t(fn()=>array_map(M::s(...),['a'=>1]));
t(fn()=>array_map(M::s(...),['b'=>1]));
t(fn()=>array_map(M::s(...),[1,'c'=>2]));
t(fn()=>array_map(fn($a,$b)=>[$a,$b],[1]));
t(fn()=>array_map(fn($a,$b)=>[$a,$b],[]));
t(fn()=>array_map(fn($a,$b)=>[$a,$b],['a'=>1]));
t(fn()=>array_map(fn($a,$b)=>[$a,$b],['b'=>1]));
t(fn()=>array_map(fn($a,$b)=>[$a,$b],[1,'c'=>2]));
t(fn()=>array_map(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),[1]));
t(fn()=>array_map(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),[]));
t(fn()=>array_map(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),['a'=>1]));
t(fn()=>array_map(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),['b'=>1]));
t(fn()=>array_map(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),[1,'c'=>2]));
