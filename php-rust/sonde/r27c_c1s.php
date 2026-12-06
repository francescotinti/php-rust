<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function tr($f){try{$r=$f();return $r instanceof Traversable?d(iterator_to_array($r,false)):d($r);}catch(Throwable $e){return get_class($e).":".$e->getMessage()."@".$e->getLine()."/".basename($e->getFile())."#".count($e->getTrace())."[".implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.count($f['args']??[]).')',$e->getTrace()))."]";}}

function g1($a,$b){echo "[body]";yield $a;yield $b;}
function g2(int $a,$b=2,...$r){yield $a;yield $b;yield from $r;}
function g3($a=1,$b){yield $a+$b;}
function &g4(array &$x,$k){yield $x;}
class G{ function m($a,$b){yield $a;} static function s($a,$b){yield $a;} function __invoke($a,$b){yield 1;}
 function __call($n,$a){return 'call:'.$n.count($a);} static function __callStatic($n,$a){return 'cs:'.$n.count($a);}
 private function pm($a,$b){yield 1;} function viaPm(...$a){return $this->pm(...$a);} 
 function __construct(public $p=0){} function cl(){return function($a,$b){yield $this->p+$a;};} static function scl(){return static function($a,$b){yield $a;};}}
abstract class AG{abstract function m($a,$b); static function mk(){return new class extends AG{function m($a,$b){yield $a;}};}}
interface IG{function m($a,$b);} class CIG implements IG{function m($a,$b=5){yield $a+$b;}}
t(function(){return tr(fn()=>g1(1));});
t(function(){return tr(fn()=>g1());});
t(function(){return tr(fn()=>g1(b:1));});
t(function(){return tr(fn()=>g1(a:1));});
t(function(){return tr(fn()=>g2());});
t(function(){return tr(fn()=>g2("x"));});
t(function(){return tr(fn()=>g2(b:3));});
t(function(){return tr(fn()=>g2(b:3,z:4));});
t(function(){return tr(fn()=>g3(5));});
t(function(){return tr(fn()=>g3(b:5));});
t(function(){return tr(fn()=>g3(a:5));});
t(function(){return tr(function(){foreach(g1(1) as $v){echo $v;}return 'done';});});
t(function(){return tr(function(){$g=g1(1);return 'made';});});
t(function(){return tr(fn()=>iterator_to_array(g1(1)));});
t(function(){return tr(fn()=>array_map('g1',[1,2]));});
t(function(){return tr(fn()=>array_map(fn($x)=>iterator_to_array(g1($x)),[1,2]));});
t(function(){return tr(function(){$f=function(){yield from g1(7);};return iterator_to_array($f(),false);});});
t(function(){return tr(function(){$f=function(){try{yield from g1(7);}finally{echo "[fin]";}};return iterator_to_array($f(),false);});});
t(function(){return tr(fn()=>(new G)->m(1));});
t(function(){return tr(fn()=>(new G)->m(b:1));});
t(function(){return tr(fn()=>G::s(1));});
t(function(){return tr(fn()=>G::s(b:1));});
t(function(){return tr(fn()=>(new G)(1));});
t(function(){return tr(fn()=>(new G)->viaPm(1));});
t(function(){return tr(fn()=>(new G)->viaPm(...['b'=>1]));});
t(function(){return tr(fn()=>(new G)->pm(1));});
t(function(){return tr(fn()=>G::pm(1));});
t(function(){return tr(fn()=>(new G(3))->cl()(1));});
t(function(){return tr(fn()=>G::scl()(1));});
t(function(){return tr(fn()=>call_user_func_array(G::scl(),['b'=>1]));});
t(function(){return tr(fn()=>call_user_func_array([new G,'m'],[1]));});
t(function(){return tr(fn()=>call_user_func_array([new G,'m'],['b'=>1]));});
t(function(){return tr(fn()=>call_user_func_array('G::s',['b'=>1]));});
t(function(){return tr(fn()=>call_user_func('g1',1));});
t(function(){return tr(fn()=>call_user_func_array('g1',[]));});
t(function(){return tr(fn()=>call_user_func_array('g3',['b'=>2]));});
t(function(){return tr(function(){$f=g1(...);return $f(1);});});
t(function(){return tr(function(){$f=(new G)->m(...);return $f(...["b"=>1]);});});
t(function(){return tr(function(){$f=G::s(...);return $f(...['b'=>1]);});});
t(function(){return tr(function(){$f='g1';return $f(...[1]);});});
t(function(){return tr(function(){$f='g1';return $f(...['b'=>1]);});});
t(function(){return tr(fn()=>AG::mk()->m(1));});
t(function(){return tr(fn()=>AG::mk()->m(b:1));});
t(function(){return tr(fn()=>(new CIG)->m());});
t(function(){return tr(fn()=>(new CIG)->m(b:1));});
t(function(){return tr(function(){$x=[1];return g4($x);});});
t(function(){return tr(function(){$x=[1];return g4(k:1);});});
t(function(){return tr(fn()=>(new ReflectionFunction('g1'))->invoke(1));});
t(function(){return tr(fn()=>(new ReflectionMethod('G','m'))->invoke(new G,1));});
t(function(){return tr(function(){$g=g1(1,2);return [$g->current(),g1(3)->current()];});});

