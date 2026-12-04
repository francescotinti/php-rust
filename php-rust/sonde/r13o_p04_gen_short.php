<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

function g2($a,$b){echo "[body]";yield 1;}
function gt(int $a,$b){yield 1;}
function gv($a,$b,...$r){yield 1;}
function gd($a,$b,$c=5){yield $c;}
function gr(&$a,$b){$a=9;yield 1;}
function &grr($a,$b){static $x=1;yield $x;}
function gf($a,$b){try{yield 1;}finally{echo "[fin]";}}
function gyf($a){yield from g2($a);}
class G{function m($a,$b){yield 1;} static function s($a,$b){yield 1;} function __invoke($a,$b){yield 1;} function cl(){return function($a,$b){yield $this;};}
 function __call($n,$a){return 'call';} private function pm($a,$b){yield 1;} function viaPm(){return $this->pm(1);}}
class Dt{function __construct(public $n){} function __destruct(){echo "[d{$this->n}]";}}
foreach(['t','tl'] as $t){
$t(fn()=>g2(1));
$t(fn()=>g2());
$t(fn()=>gt("x"));
$t(fn()=>gt(1.5));
$t(fn()=>gv(1));
$t(fn()=>gd(1));
$t(function(){$r=gr($q);return $q??'unset';});
$t(fn()=>grr(1));
$t(fn()=>gf(1));
$t(fn()=>iterator_to_array(gyf(1)));
$t(fn()=>(new G)->m(1));
$t(fn()=>G::s(1));
$t(fn()=>(new G)(1));
$t(fn()=>((new G)->cl())(1));
$t(fn()=>(new G)->viaPm());
$t(fn()=>(function($a,$b){yield 1;})(1));
$t(fn()=>(static function($a,$b){yield 1;})());
$t(fn()=>array_map('g2',[1,2]));
$t(fn()=>array_map([new G,'m'],[1]));
$t(fn()=>call_user_func('g2',1));
$t(fn()=>call_user_func_array('g2',[1]));
$t(fn()=>call_user_func_array('g2',['a'=>1]));
$t(fn()=>call_user_func_array('g2',['b'=>1]));
$t(fn()=>g2(b:1));
$t(fn()=>g2(a:1));
$t(fn()=>g2(...)(1));
$t(fn()=>(new G)->m(...)(1));
$t(fn()=>g2(new Dt(1)));
$t(function(){foreach(g2(1) as $v){} return 'no';});
$t(fn()=>iterator_to_array(g2(1,2)));
$t(fn()=>(new ReflectionFunction('g2'))->invoke(1));
$t(fn()=>usort($GLOBALS['arr'],'gd'));
}
$arr=[1,2];
