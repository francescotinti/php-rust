<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
function uf(&$a,$b,$c=0){$a=5;return [$a,$b,$c];}
function ug(int &$a,string $b,&...$r){return [$a,$b,count($r)];}
class K{function __construct(public $z=0){} function m(&$a,$b,$c=0){$a=6;return [$a,$b,$c];} static function s(&$a,$b,$c=0){$a=7;return [$a,$b,$c];} function __invoke(&$a,$b){return [$a,$b];}}
class C2{function __construct(&$a,$b,$c=0){$a=8;}}
$cl=function(&$a,$b,$c=0){$a=9;return [$a,$b,$c];};
t(function(){$x=1;return call_user_func_array($GLOBALS['cl'],['c'=>1,'a'=>&$x]);});
t(function(){$x=1;$c=$GLOBALS['cl'];return $c(...['c'=>1,'a'=>&$x]);});
t(function(){$x=1;return call_user_func_array(new K,['c'=>1,'a'=>&$x]);});
t(function(){$x=1;$c=new K;return $c(...['c'=>1,'a'=>&$x]);});
t(function(){$x=1;return call_user_func_array('uf',['a'=>&$x,'b'=>2]);});
t(function(){$x=1;$c='uf';return $c(...['a'=>&$x,'b'=>2]);});
t(function(){$x=1;return call_user_func_array('ug',['a'=>&$x,'b'=>2]);});
t(function(){$x=1;$c='ug';return $c(...['a'=>&$x,'b'=>2]);});
t(function(){$x=1;return call_user_func_array('K::s',['a'=>&$x,'b'=>2]);});
t(function(){$x=1;$c='K::s';return $c(...['a'=>&$x,'b'=>2]);});
t(function(){$x=1;return call_user_func_array([new K,'m'],['a'=>&$x,'b'=>2]);});
t(function(){$x=1;$c=[new K,'m'];return $c(...['a'=>&$x,'b'=>2]);});
t(function(){$x=1;return call_user_func_array(['K','s'],['a'=>&$x,'b'=>2]);});
t(function(){$x=1;$c=['K','s'];return $c(...['a'=>&$x,'b'=>2]);});
t(function(){$x=1;return call_user_func_array($GLOBALS['cl'],['a'=>&$x,'b'=>2]);});
t(function(){$x=1;$c=$GLOBALS['cl'];return $c(...['a'=>&$x,'b'=>2]);});
t(function(){$x=1;return call_user_func_array(new K,['a'=>&$x,'b'=>2]);});
t(function(){$x=1;$c=new K;return $c(...['a'=>&$x,'b'=>2]);});
t(function(){$x=1;return call_user_func_array('uf',[1,'c'=>2]);});
t(function(){$x=1;$c='uf';return $c(...[1,'c'=>2]);});
t(function(){$x=1;return call_user_func_array('ug',[1,'c'=>2]);});
t(function(){$x=1;$c='ug';return $c(...[1,'c'=>2]);});
t(function(){$x=1;return call_user_func_array('K::s',[1,'c'=>2]);});
t(function(){$x=1;$c='K::s';return $c(...[1,'c'=>2]);});
t(function(){$x=1;return call_user_func_array([new K,'m'],[1,'c'=>2]);});
t(function(){$x=1;$c=[new K,'m'];return $c(...[1,'c'=>2]);});
t(function(){$x=1;return call_user_func_array(['K','s'],[1,'c'=>2]);});
t(function(){$x=1;$c=['K','s'];return $c(...[1,'c'=>2]);});
t(function(){$x=1;return call_user_func_array($GLOBALS['cl'],[1,'c'=>2]);});
t(function(){$x=1;$c=$GLOBALS['cl'];return $c(...[1,'c'=>2]);});
t(function(){$x=1;return call_user_func_array(new K,[1,'c'=>2]);});
t(function(){$x=1;$c=new K;return $c(...[1,'c'=>2]);});
t(function(){$x=1;return call_user_func_array('uf',[&$x,'c'=>2]);});
t(function(){$x=1;$c='uf';return $c(...[&$x,'c'=>2]);});
