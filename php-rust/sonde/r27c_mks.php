<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function tr($f){try{$r=$f();return $r instanceof Traversable?d(iterator_to_array($r,false)):d($r);}catch(Throwable $e){return get_class($e).":".$e->getMessage()."@".$e->getLine()."/".basename($e->getFile())."#".count($e->getTrace())."[".implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'('.count($f['args']??[]).')',$e->getTrace()))."]";}}

class MG{ function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];} function real($a,$b=2,...$r){return func_get_args();}
 function __invoke(...$a){return $a;} }
function vp(...$p){return [$p,func_get_args(),func_num_args()];} function fx($a,$b=2){return func_get_args();}
class MyAO extends ArrayObject{} class MyAO2 extends ArrayObject{function __construct($a,$b=0,...$r){parent::__construct($a,$b);} function offsetGet($k,...$more):mixed{return [$k,$more];}}
class MyEx extends Exception{} class MyEx2 extends Exception{function __construct($m,...$r){parent::__construct($m);$this->r=$r;} public $r;}
class MyIt extends ArrayIterator{function __construct(...$a){parent::__construct(...$a);}}
t(function(){return tr(fn()=>(new MG)->zz(...['a'=>1],...[2]));});
t(function(){return tr(fn()=>(new MG)->zz(...['a'=>1,2]));});
t(function(){return tr(fn()=>MG::zz(...['a'=>1],...[2,3]));});
t(function(){return tr(fn()=>(new MG)->zz(...['a'=>1],...['a'=>2]));});
t(function(){return tr(fn()=>MG::zz(...["\0"=>1]));});
t(function(){return tr(fn()=>(new MG)->real(...['b'=>1],...[5,6]));});
t(function(){return tr(fn()=>(new MG)->real(...['b'=>1],...[5],...[6,7]));});
t(function(){return tr(fn()=>(new MG)(...['k'=>1],...[2]));});
t(function(){return tr(fn()=>call_user_func_array(new MG,['k'=>1,'j'=>2]));});
t(function(){return tr(fn()=>call_user_func_array([new MG,'zz'],['k'=>1,2]));});
t(function(){return tr(fn()=>call_user_func_array('MG::zz',['k'=>1,'k2'=>2]));});
t(function(){return tr(fn()=>vp(...['a'=>1],...[2,3]));});
t(function(){return tr(fn()=>vp(...['a'=>1],...[2],...['b'=>3],...[4]));});
t(function(){return tr(fn()=>vp(1,...['a'=>1],...['a'=>2]));});
t(function(){return tr(fn()=>fx(...['b'=>1],...[2]));});
t(function(){return tr(fn()=>fx(...['b'=>1],...[2,3]));});
t(function(){return tr(fn()=>fx(...['a'=>1],...[2,3,4]));});
t(function(){return tr(fn()=>array_map('vp',...['array'=>[1]]));});
t(function(){return tr(fn()=>str_replace(...['search'=>'a','replace'=>'b'],...['banana']));});
t(function(){return tr(fn()=>str_replace(...['subject'=>'banana','search'=>'a','replace'=>'b']));});
t(function(){return tr(fn()=>implode(...['separator'=>','],...[[1,2]]));});
t(function(){return tr(fn()=>in_array(...['needle'=>1,'haystack'=>[1]],...[true]));});
t(function(){return tr(fn()=>array_slice(...['array'=>[1,2,3]],...[1]));});
t(function(){return tr(fn()=>count(new MyAO(...['array'=>[1,2]])));});
t(function(){return tr(fn()=>count(new MyAO(...['array'=>[1,2]],...[0])));});
t(function(){return tr(fn()=>count(new MyAO(...['array'=>[1,2]],...[0,'ArrayIterator',9])));});
t(function(){return tr(fn()=>count(new MyAO2(...['a'=>[1,2]],...[0,'x',9])));});
t(function(){return tr(fn()=>(new MyAO2([1]))->offsetGet(...['k'=>0],...[1,2]));});
t(function(){return tr(fn()=>(new MyAO([1]))->offsetGet(...['key'=>0],...[1]));});
t(function(){return tr(fn()=>(new MyAO([1]))->offsetSet(...['key'=>0],...[1]));});
t(function(){return tr(fn()=>(new MyAO([1]))->offsetSet(...['value'=>0]));});
t(function(){return tr(fn()=>(new MyEx(...['message'=>'m'],...[3]))->getCode());});
t(function(){return tr(fn()=>(new MyEx(...['code'=>4,'message'=>'m']))->getCode());});
t(function(){return tr(fn()=>(new MyEx2(...['m'=>'m'],...[3,4]))->r);});
t(function(){return tr(fn()=>(new Exception(...['message'=>'m'],...[3]))->getCode());});
t(function(){return tr(fn()=>(new Exception(...['message'=>'m'],...[3,null,5]))->getCode());});
t(function(){return tr(fn()=>count(new MyIt(...['array'=>[1]],...[0])));});
t(function(){return tr(fn()=>count(new MyIt([1],0,5)));});
t(function(){return tr(fn()=>Closure::fromCallable('fx')(...['b'=>1],...[2]));});
t(function(){return tr(fn()=>(new ReflectionFunction('vp'))->invokeArgs(['a'=>1,2]));});
t(function(){return tr(fn()=>(function(){return func_get_args();})->call(new MG,...['a'=>1],...[2]));});
t(function(){return tr(fn()=>(new SplFixedArray(...['size'=>2]))->getSize());});
t(function(){return tr(fn()=>DateTime::createFromFormat(...['format'=>'Y','datetime'=>'2020'])->format('Y'));});
t(function(){return tr(fn()=>(new SplObjectStorage)->attach(...['object'=>new stdClass],...[5]));});
t(function(){return tr(fn()=>json_encode(vp(...['a'=>1],...[2])));});
