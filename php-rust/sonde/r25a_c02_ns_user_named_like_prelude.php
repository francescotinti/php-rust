<?php
namespace App { function hash_init($algo,$flags=0){return [$algo,$flags,\func_get_args()];} function date_create($datetime='x'){return [$datetime,\func_get_args()];} function is_countable($value){return \func_get_args();}
 class ArrayObject{function __construct(public $array=[]){$this->g=\func_get_args();} public $g; function append($value){return \func_get_args();} static function s($a){return \func_get_args();}}
 class DateTime{function format($format){return \func_get_args();}}
 enum Z:int{case A=1; static function fromx($value){return \func_get_args();}}
}
namespace App2 { use function App\hash_init; use App\ArrayObject; use App\DateTime;
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(fn()=>hash_init(...['algo'=>'md5'],...[1]));
t(fn()=>hash_init(...['algo'=>'md5'],...[1,2]));
t(fn()=>hash_init(...['algo'=>'md5'],...[1,2,3]));
t(fn()=>\App\date_create(...['datetime'=>'md5'],...[1]));
t(fn()=>\App\is_countable(...['value'=>[]],...[1,2]));
t(fn()=>(new ArrayObject(...['array'=>[1]],...[1]))->g);
t(fn()=>(new ArrayObject(...['array'=>[1]],...[1,2,3]))->g);
t(fn()=>(new ArrayObject)->append(...['value'=>1],...[2]));
t(fn()=>ArrayObject::s(...['a'=>1],...[2]));
t(fn()=>(new DateTime)->format(...['format'=>'Y'],...[2]));
t(fn()=>\App\Z::fromx(...['value'=>1],...[2]));
t(fn()=>\App\Z::from(...['value'=>1],...[2]));
t(fn()=>call_user_func_array('App\\hash_init',['algo'=>'md5',1,2,3]));
t(fn()=>call_user_func_array([new ArrayObject,'append'],['value'=>1,2]));
t(fn()=>call_user_func_array('App\\ArrayObject::s',['a'=>1,2]));
t(fn()=>(function(){$f='App\\hash_init';return $f(...['algo'=>'a'],...[1,2,3]);})());
t(fn()=>(function(){$f=hash_init(...);return $f(...['algo'=>'a'],...[1,2,3]);})());
t(fn()=>(function(){$c='App\\ArrayObject';return (new $c(...['array'=>[1]],...[1,2]))->g;})());
t(fn()=>\hash_init(...['algo'=>'md5'],...[0])::class);
t(fn()=>\hash_init(...['algo'=>'md5'],...[0,''])::class);
t(fn()=>\hash_init(...['algo'=>'md5'],...[0,'',[]])::class);
t(fn()=>\hash_init(...['algo'=>'md5'],...[0,'',[],5])::class);
t(fn()=>\is_countable(...['value'=>[]],...[1]));
t(fn()=>\is_countable(...['value'=>[]]));
t(fn()=>\enum_exists(...['enum'=>'App\\Z'],...[true]));
t(fn()=>\enum_exists(...['enum'=>'App\\Z'],...[true,1]));
t(fn()=>\date_create(...['datetime'=>'2020-01-01'],...[null])->format('Y'));
t(fn()=>\date_create(...['datetime'=>'2020-01-01'],...[null,1])->format('Y'));
t(fn()=>\hash_file(...['algo'=>'md5'],...[__FILE__,false,[]])===md5_file(__FILE__));
t(fn()=>\curl_version(...['x'=>1]));
}
