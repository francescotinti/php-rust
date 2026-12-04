<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

function f(int $a, int $b, int $c=0){return "$a,$b,$c";}
function fs(string $a, string $b, ?array $c=null){return "$a,$b";}
function fu(int|string $a, float $b, bool $c=false){return 1;}
function fo(stdClass $a, $b, ?stdClass $c=null){return 1;}
function fv(int $a,$b,int ...$r){return 1;}
function fc(callable $a, $b, ?callable $c=null){return 1;}
function fi(iterable $a, $b, iterable $c=[]){return 1;}
class K{function m(int $a,int $b,int $c=0){return 1;} static function s(int $a,int $b,int $c=0){return 1;} function __construct(public int $a=0,public int $b=0,public int $c=0){}}
class K2{function __construct(public int $a,public int $b,public int $c=0){}}
t(fn()=>f(c:"x",a:1));
t(fn()=>f(b:"x"));
t(fn()=>f(c:[],a:1));
t(fn()=>f(c:null,a:1));
t(fn()=>fs(c:5,a:"q"));
t(fn()=>fs(b:[]));
t(fn()=>fs(c:"zz",a:"q"));
t(fn()=>fu(c:[],a:1));
t(fn()=>fu(b:"abc"));
t(fn()=>fo(c:5,a:new stdClass));
t(fn()=>fo(b:1,c:"k"));
t(fn()=>fv(b:1,x:"zz"));
t(fn()=>fv(b:1,x:[]));
t(fn()=>fc(c:"nope",a:'strlen'));
t(fn()=>fc(b:1,c:5));
t(fn()=>fi(c:5,a:[]));
t(fn()=>(new K)->m(c:"x",a:1));
t(fn()=>(new K)->m(b:"x"));
t(fn()=>K::s(c:"x",a:1));
t(fn()=>K::s(b:[]));
t(fn()=>new K2(c:"x",a:1));
t(fn()=>new K2(b:"x"));
t(fn()=>f(...['c'=>"x",'a'=>1]));
t(fn()=>f(...['b'=>"x"]));
t(fn()=>(new K)->m(...['c'=>"x",'a'=>1]));
t(fn()=>K::s(...['b'=>"x"]));
t(fn()=>new K2(...['c'=>"x",'a'=>1]));
$cl=function(int $a,int $b,int $c=0){return 1;};
t(fn()=>$cl(...['c'=>"x",'a'=>1]));
t(fn()=>$cl->__invoke(c:"x",a:1));
t(fn()=>$cl->call(new K,c:"x",a:1));
t(fn()=>f(c:"7",a:1));
t(fn()=>f(c:"7",a:1,b:2));
t(fn()=>f(b:"7",a:"8"));
