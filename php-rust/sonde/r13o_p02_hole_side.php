<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

class S{function __construct(public $n="s"){} function __toString(){echo "[ts{$this->n}]";return "s";}}
class Dt{function __construct(public $n){} function __destruct(){echo "[d{$this->n}]";}}
function g(string $a, $b, string $c=""){return "$a,$b,$c";}
function fi(int $a, $b, int $c=0){return "$a,$b,$c";}
function fb(bool $a,$b,bool $c=false){return 1;}
function ff(float $a,$b,float $c=0.0){return 1;}
function fr(&$a,$b,&$c=null){$a=1;$c=2;return 1;}
function fd($a,$b,$c=null){return 1;}
class M{function m(string $a,$b,string $c=""){return 1;} static function s(int $a,$b,int $c=0){return 1;}}
t(fn()=>g(c:new S,a:"q"));
t(fn()=>g(b:1,c:new S));
t(fn()=>g(c:new S(1),a:new S(2)));
t(fn()=>fi(c:1.5,a:1));
t(fn()=>fi(b:1,c:2.5));
t(fn()=>fi(c:"1.0",a:1));
t(fn()=>fi(b:1,c:null));
t(fn()=>fb(c:"x",a:true));
t(fn()=>ff(b:1,c:"1e2"));
t(fn()=>g(c:1.5,a:2));
t(fn()=>g(b:1,c:true));
t(function(){$r=fr(c:$zz,a:$yy);return [$zz??'u',$yy??'u'];});
t(function(){try{fr(c:$zz,a:$yy);}catch(Error $e){} return [isset($zz),isset($yy),array_keys(get_defined_vars())];});
t(function(){try{fr(b:1,c:$q);}catch(Error $e){echo get_class($e);} return array_keys(get_defined_vars());});
t(fn()=>fd(c:new Dt(1),a:new Dt(2)));
t(fn()=>fd(b:new Dt(3),c:new Dt(4)));
t(fn()=>(new M)->m(c:new S,a:"q"));
t(fn()=>M::s(c:1.5,a:1));
t(fn()=>M::s(b:1,c:9.5));
t(fn()=>call_user_func_array('g',['c'=>new S,'a'=>"q"]));
t(fn()=>call_user_func_array('fi',['c'=>1.5,'a'=>1]));
t(fn()=>call_user_func_array([new M,'m'],['c'=>new S,'a'=>"q"]));
t(fn()=>call_user_func_array('M::s',['b'=>1,'c'=>9.5]));
t(function(){$f='g';return $f(...['c'=>new S,'a'=>"q"]);});
t(function(){$f='fi';return $f(...['b'=>1,'c'=>2.5]);});
t(function(){$f=fi(...);return $f(...['c'=>2.5,'a'=>1]);});
t(fn()=>g(...['c'=>new S,'a'=>"q"]));
t(fn()=>fi(c:PHP_INT_MAX+1,a:1));
t(fn()=>g(c:new S(7),a:"q",b:2));
t(fn()=>fi(c:1.5,a:1,b:2));
