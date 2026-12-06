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
t(fn()=>usort($GLOBALS['arr'],'f'));
t(fn()=>usort($GLOBALS['arr'],'fv'));
t(fn()=>usort($GLOBALS['arr'],'ft'));
t(fn()=>usort($GLOBALS['arr'],'fo'));
t(fn()=>usort($GLOBALS['arr'],'fg'));
t(fn()=>usort($GLOBALS['arr'],'fr'));
t(fn()=>usort($GLOBALS['arr'],[new M,'m']));
t(fn()=>usort($GLOBALS['arr'],'M::s'));
t(fn()=>usort($GLOBALS['arr'],['M','s']));
t(fn()=>usort($GLOBALS['arr'],new M));
t(fn()=>usort($GLOBALS['arr'],[new M,'g']));
t(fn()=>usort($GLOBALS['arr'],$GLOBALS['cl']));
t(fn()=>usort($GLOBALS['arr'],f(...)));
t(fn()=>usort($GLOBALS['arr'],(new M)->m(...)));
t(fn()=>usort($GLOBALS['arr'],M::s(...)));
t(fn()=>usort($GLOBALS['arr'],fn($a,$b)=>[$a,$b]));
t(fn()=>usort($GLOBALS['arr'],Closure::bind(function($a,$b){return [$this->z,$a,$b];},new B,B::class)));
