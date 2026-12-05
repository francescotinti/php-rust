<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
function uf(&$a,$b,$c=0){$a=5;return [$a,$b,$c];}
function ug(int &$a,string $b,&...$r){return [$a,$b,count($r)];}
class K{function __construct(public $z=0){} function m(&$a,$b,$c=0){$a=6;return [$a,$b,$c];} static function s(&$a,$b,$c=0){$a=7;return [$a,$b,$c];} function __invoke(&$a,$b){return [$a,$b];}}
class C2{function __construct(&$a,$b,$c=0){$a=8;}}
$cl=function(&$a,$b,$c=0){$a=9;return [$a,$b,$c];};
t(function(){$x=1;return call_user_func_array('K::s',['a'=>1,'b'=>2]);});
t(function(){$x=1;$c='K::s';return $c(...['a'=>1,'b'=>2]);});
t(function(){$x=1;return call_user_func_array([new K,'m'],['a'=>1,'b'=>2]);});
t(function(){$x=1;$c=[new K,'m'];return $c(...['a'=>1,'b'=>2]);});
t(function(){$x=1;return call_user_func_array(['K','s'],['a'=>1,'b'=>2]);});
t(function(){$x=1;$c=['K','s'];return $c(...['a'=>1,'b'=>2]);});
t(function(){$x=1;return call_user_func_array($GLOBALS['cl'],['a'=>1,'b'=>2]);});
t(function(){$x=1;$c=$GLOBALS['cl'];return $c(...['a'=>1,'b'=>2]);});
t(function(){$x=1;return call_user_func_array(new K,['a'=>1,'b'=>2]);});
t(function(){$x=1;$c=new K;return $c(...['a'=>1,'b'=>2]);});
t(function(){$x=1;return call_user_func_array('uf',['b'=>2]);});
t(function(){$x=1;$c='uf';return $c(...['b'=>2]);});
t(function(){$x=1;return call_user_func_array('ug',['b'=>2]);});
t(function(){$x=1;$c='ug';return $c(...['b'=>2]);});
t(function(){$x=1;return call_user_func_array('K::s',['b'=>2]);});
t(function(){$x=1;$c='K::s';return $c(...['b'=>2]);});
t(function(){$x=1;return call_user_func_array([new K,'m'],['b'=>2]);});
t(function(){$x=1;$c=[new K,'m'];return $c(...['b'=>2]);});
t(function(){$x=1;return call_user_func_array(['K','s'],['b'=>2]);});
t(function(){$x=1;$c=['K','s'];return $c(...['b'=>2]);});
t(function(){$x=1;return call_user_func_array($GLOBALS['cl'],['b'=>2]);});
t(function(){$x=1;$c=$GLOBALS['cl'];return $c(...['b'=>2]);});
t(function(){$x=1;return call_user_func_array(new K,['b'=>2]);});
t(function(){$x=1;$c=new K;return $c(...['b'=>2]);});
t(function(){$x=1;return call_user_func_array('uf',['c'=>1,'a'=>&$x]);});
t(function(){$x=1;$c='uf';return $c(...['c'=>1,'a'=>&$x]);});
t(function(){$x=1;return call_user_func_array('ug',['c'=>1,'a'=>&$x]);});
t(function(){$x=1;$c='ug';return $c(...['c'=>1,'a'=>&$x]);});
t(function(){$x=1;return call_user_func_array('K::s',['c'=>1,'a'=>&$x]);});
t(function(){$x=1;$c='K::s';return $c(...['c'=>1,'a'=>&$x]);});
t(function(){$x=1;return call_user_func_array([new K,'m'],['c'=>1,'a'=>&$x]);});
t(function(){$x=1;$c=[new K,'m'];return $c(...['c'=>1,'a'=>&$x]);});
t(function(){$x=1;return call_user_func_array(['K','s'],['c'=>1,'a'=>&$x]);});
t(function(){$x=1;$c=['K','s'];return $c(...['c'=>1,'a'=>&$x]);});
