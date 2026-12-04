<?php
namespace { function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
}
namespace NS { #[\Deprecated("nsf")] function nf(){return 1;} class NC{ #[\Deprecated] function m(){return 2;} #[\Deprecated] static function s(){return 3;} } }
namespace {
class It2 implements Iterator{ private $i=0; #[\Deprecated] function current():mixed{return $this->i*10;} #[\Deprecated] function key():mixed{return $this->i;} #[\Deprecated] function next():void{$this->i++;} #[\Deprecated] function rewind():void{$this->i=0;} #[\Deprecated] function valid():bool{return $this->i<2;} }
class Str{ #[\Deprecated] function __toString(){return "str";} }
class CT{ public $x=1; function __construct(){throw new Exception("ctor");} function __destruct(){echo "(dtor)";} }
class PC{ #[\Deprecated("pc")] function __construct(public $a=1){} }
class CC2 extends PC{ function __construct(){parent::__construct(5);} }
class CC3 extends PC{}
class St{ #[\Deprecated] static function make(){return new static;} #[\Deprecated] function chain(){return $this;} }
#[\Deprecated] function defaults($a=[1,2],$b=PHP_EOL,...$rest){return func_num_args();}
#[\Deprecated] function refret(&$a){$a[]=1;return count($a);}
#[\Deprecated("m")] function rec($n){return $n?rec($n-1)+1:0;}
function cnt($f){$c=[];set_error_handler(function($n,$s,$file,$line)use(&$c){$c[]="$s@$line";return true;});try{$r=$f();}finally{restore_error_handler();}return [$c,$r];}
t(fn()=>cnt(fn()=>\NS\nf()));
t(fn()=>cnt(fn()=>(new \NS\NC)->m()));
t(fn()=>cnt(fn()=>\NS\NC::s()));
t(fn()=>cnt(function(){$r=[];foreach(new It2 as $k=>$v)$r[$k]=$v;return $r;}));
t(fn()=>cnt(fn()=>iterator_to_array(new It2)));
t(fn()=>cnt(fn()=>"x".new Str));
t(fn()=>cnt(fn()=>strlen((string)new Str)));
t(fn()=>cnt(fn()=>in_array("str",[new Str])));
t(function(){try{new CT;}catch(Exception $e){return $e->getMessage();}});
t(fn()=>cnt(fn()=>(new PC)->a));
t(fn()=>cnt(fn()=>(new CC2)->a));
t(fn()=>cnt(fn()=>(new CC3(7))->a));
t(fn()=>cnt(fn()=>get_class(St::make()->chain()->chain())));
t(fn()=>cnt(fn()=>defaults()));
t(fn()=>cnt(fn()=>defaults(1,2,3,4)));
t(fn()=>cnt(fn()=>defaults(b:1)));
t(fn()=>cnt(function(){$a=[];return refret($a)+refret($a);}));
t(fn()=>cnt(fn()=>rec(2)));
t(fn()=>cnt(fn()=>
   rec(
     0)));
t(fn()=>cnt(fn()=>array_map('rec',[0])));
t(fn()=>cnt(fn()=>call_user_func_array('rec',['n'=>0])));
t(fn()=>cnt(function(){$f='rec';return $f(...['n'=>0]);}));
t(function(){try{return __phpr_deprecated([]);}catch(Error $e){return get_class($e);}});
t(function(){try{return call_user_func('__phpr_deprecated',['x']);}catch(Error $e){return get_class($e);}});
t(function(){try{return array_map('__phpr_deprecated',[['x']]);}catch(Error $e){return get_class($e);}});
t(fn()=>is_callable('__phpr_deprecated'));
t(fn()=>in_array('__phpr_deprecated',get_defined_functions()['internal']));
t(function(){set_error_handler(#[\Deprecated] function($n,$s){echo "(h:$s)";return true;});try{trigger_error("u",E_USER_NOTICE);return 1;}finally{restore_error_handler();}});
t(function(){spl_autoload_register($l=#[\Deprecated] function($c){echo "(al:$c)";});$r=class_exists('Nope1');spl_autoload_unregister($l);return $r;});
t(function(){ob_start(#[\Deprecated] fn($b)=>strtoupper($b));echo "buf";ob_end_flush();return 1;});
t(fn()=>cnt(function(){$o=new class{ #[\Deprecated] function m(){return 1;} }; return $o->m();})[1]);
t(fn()=>cnt(fn()=>(new ReflectionMethod('St','chain'))->invoke(new St)===null));
t(fn()=>cnt(fn()=>array_sum(array_map(fn($i)=>rec(0),range(1,50))))[1]);
t(fn()=>count(cnt(function(){for($i=0;$i<200;$i++)rec(0);return 1;})[0]));
}
