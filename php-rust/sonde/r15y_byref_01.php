<?php
function t(callable $f){static $n=0;$n++;$w=[];set_error_handler(function($no,$s)use(&$w){$w[]=$s;return true;});try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n";}restore_error_handler();foreach($w as $i=>$s)echo "#{$n}W$i $s\n";}
function uf(&$a,$b,$c=0){$a=5;return [$a,$b,$c];}
function ug(int &$a,string $b,&...$r){return [$a,$b,count($r)];}
class K{function __construct(public $z=0){} function m(&$a,$b,$c=0){$a=6;return [$a,$b,$c];} static function s(&$a,$b,$c=0){$a=7;return [$a,$b,$c];} function __invoke(&$a,$b){return [$a,$b];}}
class C2{function __construct(&$a,$b,$c=0){$a=8;}}
$cl=function(&$a,$b,$c=0){$a=9;return [$a,$b,$c];};
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(a:$x,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(c:$x,a:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(a:$x[0],c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(a:$o->p,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(a:strlen("x"),c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(a:null,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s(1,c:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return K::s($x,c:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(c:1,a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(a:1,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(c:1,a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(a:$x,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(c:$x,a:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(a:$x[0],c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(a:$o->p,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(a:strlen("x"),c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(a:null,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m(1,c:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return (new K)->m($x,c:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(c:1,a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(a:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(a:1,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(c:1,a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(a:$x);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(a:$x,b:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(c:$x,a:2);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(a:$x[0],c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(a:$o->p,c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(a:strlen("x"),c:1);});
t(function(){$x=1;$o=new stdClass;$o->p=1;return new C2(a:null,c:1);});
