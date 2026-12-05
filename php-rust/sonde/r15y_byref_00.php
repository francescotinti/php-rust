<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
function uf(&$a,$b,$c=0){$a=5;return [$a,$b,$c];}
function ug(int &$a,string $b,&...$r){return [$a,$b,count($r)];}
class K{function __construct(public $z=0){} function m(&$a,$b,$c=0){$a=6;return [$a,$b,$c];} static function s(&$a,$b,$c=0){$a=7;return [$a,$b,$c];} function __invoke(&$a,$b){return [$a,$b];}}
class C2{function __construct(&$a,$b,$c=0){$a=8;}}
$cl=function(&$a,$b,$c=0){$a=9;return [$a,$b,$c];};
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(c:1,a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(a:1,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(c:1,a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(a:$x,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(c:$x,a:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(a:$x[0],c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(a:$o->p,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(a:strlen("x"),c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(a:null,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf(1,c:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return uf($x,c:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(c:1,a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(a:1,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(c:1,a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(a:$x,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(c:$x,a:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(a:$x[0],c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(a:$o->p,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(a:strlen("x"),c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(a:null,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug(1,c:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return ug($x,c:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(c:1,a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(a:1,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(c:1,a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(a:$x);});
