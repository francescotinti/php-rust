<?php declare(strict_types=1);
$GLOBALS['W']=[];
set_error_handler(function($n,$s,$f,$l){$m=([2=>'Warning',8=>'Notice',8192=>'Deprecated',16384=>'Deprecated',512=>'Warning',1024=>'Notice'][$n]??$n).': '.$s.'@'.$l;$GLOBALS['W'][]=$m;return true;});
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_string($k)?$k.'=>':'').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function t($f){static $n=0;$n++;$GLOBALS['W']=[];try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine();}echo "#$n ",$r,$GLOBALS['W']?' | '.implode(' ; ',$GLOBALS['W']):'',"\n";}
function r1(&$a,$b=2){$a.="!";return [$a,$b];}
function r2($a,&$b=2){$b.="!";return [$a,$b];}
function r3(&...$r){return $r;}
function r4($a,&...$r){return [$a,$r];}
function r5(&$a,&$b,$c=0){return [$a,$b,$c];}
function r6(int &$a,string &$b="s"){return [$a,$b];}
class M{function m(&$a,$b=2){return [$a,$b];} static function s($a,&$b=2){return [$a,$b];} function __invoke(&$a,&...$r){return [$a,$r];} function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
t(function(){$v='v';$w='w';$c='r1';$r=$c(...['a'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r1';$r=$c(...[1,'b'=>2,'b2'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r1';$r=$c(...['pattern'=>'/a/','subject'=>'a','matches'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r2';$r=$c(...['z'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r2';$r=$c(...[$v,'a'=>&$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r2';$r=$c(...[1,'0'=>2,'b'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r3';$r=$c(...['b'=>2,'a'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r3';$r=$c(...[1,2,3,'a'=>4]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r4';$r=$c(...['b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r4';$r=$c(...[&$v,'b'=>$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r4';$r=$c(...['c'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r5';$r=$c(...[1,2,'z'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r5';$r=$c(...['a'=>[1],'b'=>'x','c'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r6';$r=$c(...[1,'a'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r6';$r=$c(...['a'=>&$v,'b'=>&$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='r6';$r=$c(...['array'=>[3,1]]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=[new M,'m'];$r=$c(...['a'=>1,'z'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=[new M,'m'];$r=$c(...['r'=>1,'a'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='M::s';$r=$c(...['a'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='M::s';$r=$c(...[1,'b'=>2,'b2'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='M::s';$r=$c(...['pattern'=>'/a/','subject'=>'a','matches'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=new M;$r=$c(...['z'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=new M;$r=$c(...[$v,'a'=>&$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=new M;$r=$c(...[1,'0'=>2,'b'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=function(&$a,$b=2){return [$a,$b];};$r=$c(...['b'=>2,'a'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=function(&$a,$b=2){return [$a,$b];};$r=$c(...[1,2,3,'a'=>4]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=r2(...);$r=$c(...['b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=r2(...);$r=$c(...[&$v,'b'=>$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=r2(...);$r=$c(...['c'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=(new M)->m(...);$r=$c(...[1,2,'z'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=(new M)->m(...);$r=$c(...['a'=>[1],'b'=>'x','c'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=[new M,'zz'];$r=$c(...[1,'a'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=[new M,'zz'];$r=$c(...['a'=>&$v,'b'=>&$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c=[new M,'zz'];$r=$c(...['array'=>[3,1]]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='preg_match';$r=$c(...['a'=>1,'z'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='preg_match';$r=$c(...['r'=>1,'a'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='sort';$r=$c(...['a'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='sort';$r=$c(...[1,'b'=>2,'b2'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='sort';$r=$c(...['pattern'=>'/a/','subject'=>'a','matches'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$c='array_push';$r=$c(...['z'=>1]);return [$r,$v,$w];});
