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
t(fn()=>(function(){try{return call_user_func_array('f',[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('f',[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('f',['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('f',['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('f',[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fv',[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fv',[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fv',['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fv',['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fv',[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('ft',[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('ft',[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('ft',['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('ft',['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('ft',[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fo',[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fo',[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fo',['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fo',['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fo',[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fg',[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fg',[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fg',['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fg',['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fg',[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fr',[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fr',[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fr',['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fr',['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('fr',[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'m'],[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'m'],[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'m'],['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'m'],['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'m'],[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('M::s',[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('M::s',[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('M::s',['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('M::s',['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array('M::s',[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(['M','s'],[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(['M','s'],[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(['M','s'],['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(['M','s'],['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(['M','s'],[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(new M,[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(new M,[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(new M,['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(new M,['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(new M,[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'g'],[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'g'],[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'g'],['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'g'],['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array([new M,'g'],[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array($GLOBALS['cl'],[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array($GLOBALS['cl'],[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array($GLOBALS['cl'],['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array($GLOBALS['cl'],['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array($GLOBALS['cl'],[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(f(...),[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(f(...),[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(f(...),['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(f(...),['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(f(...),[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array((new M)->m(...),[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array((new M)->m(...),[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array((new M)->m(...),['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array((new M)->m(...),['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array((new M)->m(...),[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(M::s(...),[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(M::s(...),[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(M::s(...),['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(M::s(...),['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(M::s(...),[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(fn($a,$b)=>[$a,$b],[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(fn($a,$b)=>[$a,$b],[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(fn($a,$b)=>[$a,$b],['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(fn($a,$b)=>[$a,$b],['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(fn($a,$b)=>[$a,$b],[1,'c'=>2]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),[1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),[]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),['a'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),['b'=>1]);}finally{echo "fin ";}})());
t(fn()=>(function(){try{return call_user_func_array(Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class),[1,'c'=>2]);}finally{echo "fin ";}})());
