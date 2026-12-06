<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function tr($f){try{$r=$f();return $r instanceof Traversable?d(iterator_to_array($r,false)):d($r);}catch(Throwable $e){return get_class($e).":".$e->getMessage()."@".$e->getLine()."/".basename($e->getFile())."#".count($e->getTrace())."[".implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.count($f['args']??[]).')',$e->getTrace()))."]";}}

set_error_handler(function($n,$s,$f,$l){echo "[EH:$s@$l args=",json_encode(array_map(fn($f)=>count($f['args']??[]),array_slice(debug_backtrace(),1,3))),"]";return true;});
spl_autoload_register(function($c){echo "[AL:$c]";});
class Dx{function __construct(public $n){} function __destruct(){echo "[~{$this->n}]";}}
function h1(int $a,$b,$c=3){return func_get_args();}
function h2(Zz $a,$b,$c=3){return 1;}
function h3($a,$b=UNDEF_CONST,$c=3){return func_get_args();}
#[\Deprecated("dd")] function h4($a,$b,$c=3){return func_get_args();}
function h5($a,&$b,$c=3){$b=9;return func_get_args();}
function h6($a,$b,...$r){return func_get_args();}
function h7($a,$b,int ...$r){return func_get_args();}
function h8(?Dx $a,$b,$c=null){return 1;}
class HH{ function __construct(public int $a,public $b,public $c=3){}
 static function s(int $a,$b,$c=3){return func_get_args();} function m(int $a,$b,$c=3){return func_get_args();}
 function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];}
 protected function pr($a,$b,$c=3){return func_get_args();} final static function fs($a,$b){return 1;}}
class HK extends HH{ function __construct(...$a){parent::__construct(...$a);} function up(...$a){return parent::m(...$a);} function self(...$a){return self::s(...$a);} function stat(...$a){return static::s(...$a);}}
t(function(){return tr(fn()=>h1(c:1,b:2));});
t(function(){return tr(fn()=>h1(c:"x",a:"y"));});
t(function(){return tr(fn()=>h1(b:1,c:2));});
t(function(){return tr(fn()=>h2(c:1,b:2));});
t(function(){return tr(fn()=>h2(b:1,a:5));});
t(function(){return tr(fn()=>h3(c:1));});
t(function(){return tr(fn()=>h3(1,c:1));});
t(function(){return tr(fn()=>h4(c:1,b:2));});
t(function(){return tr(fn()=>h4(1,c:2));});
t(function(){return tr(fn()=>h4(1,2));});
t(function(){return tr(function(){$v=1;return h5(c:1,b:$v);});});
t(function(){return tr(function(){return [h5(1,$nv),$nv];});});
t(function(){return tr(function(){return h5(c:1,a:$undef);});});
t(function(){return tr(fn()=>h6(b:1,z:2));});
t(function(){return tr(fn()=>h6(...['b'=>1,'z'=>2]));});
t(function(){return tr(fn()=>h7(b:1,z:"q"));});
t(function(){return tr(fn()=>h7(1,z:"q"));});
t(function(){return tr(fn()=>h8(c:new Dx(1),b:new Dx(2)));});
t(function(){return tr(fn()=>h8(new Dx(3),c:new Dx(4)));});
t(function(){return tr(fn()=>h1(c:new Dx(5),b:new Dx(6)));});
t(function(){return tr(fn()=>new HH(c:1,b:2));});
t(function(){return tr(fn()=>new HH(b:1,a:"x"));});
t(function(){return tr(fn()=>new HH(...['c'=>1,'b'=>2]));});
t(function(){return tr(fn()=>HH::s(c:1,b:2));});
t(function(){return tr(fn()=>HH::s(...['c'=>1,'b'=>2]));});
t(function(){return tr(fn()=>(new HH(1,2))->m(c:1,b:2));});
t(function(){return tr(fn()=>(new HH(1,2))->m(...['c'=>1,'b'=>2]));});
t(function(){return tr(fn()=>(new HH(1,2))->pr(c:1,b:2));});
t(function(){return tr(fn()=>(new HH(1,2))->pr(...['c'=>1,'b'=>2]));});
t(function(){return tr(fn()=>HH::pr(c:1,b:2));});
t(function(){return tr(fn()=>HH::nope(c:1,b:2));});
t(function(){return tr(fn()=>new HK(c:1,b:2));});
t(function(){return tr(fn()=>new HK(1,c:1));});
t(function(){return tr(fn()=>(new HK(1,2))->up(c:1,b:2));});
t(function(){return tr(fn()=>(new HK(1,2))->self(c:1,b:2));});
t(function(){return tr(fn()=>(new HK(1,2))->stat(c:1,b:"z"));});
t(function(){return tr(fn()=>call_user_func_array([new HK(1,2),'up'],['c'=>1,'b'=>2]));});
t(function(){return tr(fn()=>call_user_func_array(['HH','fs'],['b'=>2]));});
t(function(){return tr(fn()=>call_user_func_array('h1',['c'=>1,'b'=>2]));});
t(function(){return tr(fn()=>call_user_func_array('h4',['c'=>1,'b'=>2]));});
t(function(){return tr(fn()=>call_user_func_array('h2',['c'=>1,'b'=>2]));});
t(function(){return tr(fn()=>array_map(fn($x)=>h1(c:$x,b:2),[1]));});
t(function(){return tr(function(){try{return h1(c:1,b:2);}finally{echo "[fin]";}});});
t(function(){return tr(function(){$f=h1(...);return $f(...['c'=>1,'b'=>2]);});});
t(function(){return tr(function(){$f=h4(...);return $f(...['c'=>1,'b'=>2]);});});
t(function(){return tr(function(){$f=Closure::fromCallable('h1');return $f(...['c'=>1,'b'=>2]);});});
t(function(){return tr(function(){$f=(new HH(1,2))->m(...);return call_user_func_array($f,['c'=>1,'b'=>2]);});});
