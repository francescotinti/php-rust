<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
class B{public $p; function __construct(public int $x=0,public ?string $y=null,&$r=null){$r='ctor';} function m(&$a,$b=2,&...$r){$a='A';foreach($r as &$q)$q='R';return [$b,array_keys($r)];} static function s(int $a=1,string $b='b',float ...$r){return [$a,$b,$r];}
 function ty(int $a,string ...$r){return [$a,$r];}}
$o=new B;$mm='m';$c='B';
t(fn()=>B::s(...['b'=>4],...[1]));
t(fn()=>B::s(...['b'=>4],...['7']));
t(fn()=>B::s(...['b'=>4],...['x']));
t(fn()=>B::s(...['a'=>'3'],...[5]));
t(fn()=>B::s(...['a'=>'3'],...[5,6,7]));
t(fn()=>B::s(...['a'=>'3'],...[5,'q']));
t(fn()=>B::s(...['b'=>'s'],...[1],...['a'=>2]));
t(fn()=>B::s(...['a'=>2,'b'=>'s'],...[1,2],...['k'=>3]));
t(fn()=>B::s(...['a'=>2,'b'=>'s'],...[1,2],...['k'=>'z']));
t(fn()=>B::s(...['a'=>2,'b'=>'s'],...[1,'z']));
t(fn()=>$c::s(...['b'=>4],...[1]));
t(fn()=>$c::s(...['a'=>'3'],...[5,6,7]));
t(fn()=>$o->ty(...['a'=>1],...['x','y']));
t(fn()=>$o->ty(...['a'=>1],...['x',[]]));
t(fn()=>$o->ty(...['r'=>1],...[2]));
t(fn()=>$o->ty(...['zz'=>'q'],...[2]));
t(fn()=>$o->ty(...['zz'=>'q'],...['a'=>2]));
t(fn()=>$o->$mm(...['zz'=>'q'],...['a'=>2]));
t(fn()=>(array)new B(...['y'=>'s'],...[5]));
t(fn()=>(array)new B(...['x'=>1],...['s']));
t(fn()=>(array)new B(...['x'=>1],...[[]]));
t(fn()=>(array)new $c(...['y'=>'s'],...[5]));
t(fn()=>(array)new $c(...['x'=>1],...['s']));
t(fn()=>(array)new B(...['x'=>1,'y'=>'k'],...[5]));
t(fn()=>(array)new B(1,...['y'=>'k']));
t(fn()=>(array)new B(1,y:'k'));
t(fn()=>(array)new $c(1,y:'k'));
t(fn()=>(array)new $c(y:'k',x:3));
t(fn()=>(array)new B(...[1],y:'k'));
t(fn()=>(array)new B(...['x'=>1],y:'k'));
t(fn()=>(array)new B(...['y'=>1],y:'k'));
t(fn()=>(array)new B(...['y'=>'j'],...[1],y:'k'));
