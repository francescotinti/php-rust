<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function f1(float|string $a){return d($a);}
function f2(float|bool|null $a=5){return d($a);}
function f3(float|array $a,float|string ...$r){return d($a,$r);}
function f4(int|float $a){return d($a);}
function f5(float|stdClass $a){return d($a);}
function f6(float|false $a){return d($a);}
function fr(float|string &$a){return d($a);}
class W{public float|string $p=1.0; public float|null $q=null; public static float|string $sp="s"; public readonly float|string $ro;
 function __construct(public float|string $pp=3){ } function setRo($v){$this->ro=$v;return d($this->ro);} function m(float|string $a=7){return d($a);}}
t(fn()=>f1(5));
t(fn()=>f1(a:5));
t(fn()=>f1(...['a'=>5]));
t(fn()=>call_user_func_array('f1',['a'=>5]));
t(fn()=>call_user_func('f1',5));
t(fn()=>array_map('f1',[5]));
t(fn()=>f2());
t(fn()=>f2(0));
t(fn()=>f2(a:PHP_INT_MAX));
t(fn()=>f3(1,2,"s",3));
t(fn()=>f3(1,x:2,y:"s"));
t(fn()=>f3(a:1,x:2));
t(fn()=>f4(5));
t(fn()=>f5(5));
t(fn()=>f6(5));
t(fn()=>f6(true));
t(function(){$x=5;return fr($x).d($x);});
t(function(){$x=5;return call_user_func_array('fr',[&$x]).d($x);});
t(function(){$x=5;return call_user_func_array('fr',['a'=>&$x]).d($x);});
t(function(){$o=new W;$o->p=5;return d($o->p);});
t(function(){$o=new W;$o->q=5;return d($o->q);});
t(function(){W::$sp=5;return d(W::$sp);});
t(function(){$o=new W;return $o->setRo(5);});
t(function(){$o=new W(pp:9);return d($o->pp);});
t(function(){$o=new W(...['pp'=>9]);return d($o->pp);});
t(function(){$o=new W;return $o->m();});
t(function(){$o=new W;return $o->m(a:8);});
t(function(){$o=new W;$r=&$o->p;$r=5;return d($o->p);});
t(function(){$o=new W;$o->p+=1;return d($o->p);});
t(function(){$o=new W;$o->p=1;$o->p++;return d($o->p);});
t(function(){$o=new W;$a=['p'=>5];foreach($a as $k=>$v)$o->$k=$v;return d($o->p);});
t(function(){$o=new W;[$o->p,$o->q]=[1,2];return d($o->p,$o->q);});
t(fn()=>(fn(float|string $a=1)=>d($a))());
t(fn()=>(fn(float|string $a)=>d($a))(...['a'=>2]));
t(function(){$o=unserialize('O:1:"W":1:{s:1:"p";i:5;}');return d($o->p);});
t(function(){$o=new W;$c=clone $o;$c->p=4;return d($c->p,$o->p);});
