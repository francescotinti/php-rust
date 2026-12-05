<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
function uf(&$a,$b,$c=0){$a=5;return [$a,$b,$c];}
function ug(int &$a,string $b,&...$r){return [$a,$b,count($r)];}
class K{function __construct(public $z=0){} function m(&$a,$b,$c=0){$a=6;return [$a,$b,$c];} static function s(&$a,$b,$c=0){$a=7;return [$a,$b,$c];} function __invoke(&$a,$b){return [$a,$b];}}
class C2{function __construct(&$a,$b,$c=0){$a=8;}}
$cl=function(&$a,$b,$c=0){$a=9;return [$a,$b,$c];};
function outer($p,$q=0){ return uf(c:1,a:1); }
function outer2($p,$q=0){ $x=1; return uf(c:1,a:$x); }
spl_autoload_register(function($c){ if($c==='AL'){ eval('class AL{static function s(&$a,$b,$c=0){return 1;}}'); try{ uf(c:1,a:1);}catch(\Throwable $e){echo "al ",get_class($e),": ",$e->getMessage()," L",$e->getLine()," T",count($e->getTrace()),"\n";} } });
t(function(){return call_user_func_array('outer',['q'=>1,'p'=>2]);});
t(function(){$c='outer';return $c(...['q'=>1,'p'=>2]);});
t(function(){return call_user_func_array('outer2',['q'=>1,'p'=>2]);});
t(function(){return call_user_func_array('AL::s',['c'=>1,'a'=>1]);});
t(function(){return uf(c:1,a:1);});
t(function(){return call_user_func_array('uf',['c'=>1,'a'=>1]);});
t(function(){return uf(c:1,a:1);});
t(function(){return call_user_func_array('strlen',['string'=>'abc']);});
t(function(){return uf(c:1,a:1);});
t(function(){try{call_user_func_array('uf',['zz'=>1]);}catch(\Throwable $e){} return uf(c:1,a:1);});
t(function(){return array_map(fn($v)=>uf(c:1,a:$v),[1]);});
t(function(){return call_user_func('uf', c:1, a:1);});
t(function(){return (new ReflectionFunction('uf'))->invokeArgs(['c'=>1,'a'=>1]);});
t(function(){return (new ReflectionFunction('uf'))->invoke(c:1,a:1);});
