<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

function f($a,$b=2){return "f:$a:$b";}
class A{ function m($a,$b=2){return "A::m:$a:$b";} static function s($a,$b=2){return static::class.":s:$a:$b";} protected function pr($a,$b=2){return "pr:$a:$b";} private function pv($a,$b=2){return "pv:$a:$b";}
 function inPr(){return call_user_func_array([$this,'pr'],['b'=>1,'a'=>0]);} function inPv(){return call_user_func_array([$this,'pv'],['b'=>1,'a'=>0]);}
 static function inS(){return call_user_func_array('static::s',['b'=>1,'a'=>0]);} }
class B extends A{ function m($a,$b=2){return "B::m:$a:$b";} static function s($a,$b=2){return "B".parent::s($a,$b);}
 function par(){return call_user_func_array('parent::m',['b'=>5,'a'=>1]);}
 function par2(){return call_user_func_array([$this,'parent::m'],['b'=>5,'a'=>1]);}
 function par3(){return call_user_func_array(['parent','m'],['b'=>5,'a'=>1]);}
 function slf(){return call_user_func_array('self::m',['b'=>5,'a'=>1]);}
 function slf2(){return call_user_func_array(['self','s'],['b'=>5,'a'=>1]);}
 function sta(){return call_user_func_array(['static','s'],['b'=>5,'a'=>1]);}
 function am(){return call_user_func_array([$this,'A::m'],['b'=>5,'a'=>1]);}
 function am2(){return call_user_func_array('A::m',['b'=>5,'a'=>1]);}
 function am3(){return call_user_func_array(['A','m'],['b'=>5,'a'=>1]);}
 function prOut(){return call_user_func_array([$this,'pr'],['b'=>5,'a'=>1]);}
 function pvOut(){return call_user_func_array([$this,'pv'],['b'=>5,'a'=>1]);}
}
t(fn()=>call_user_func_array('nonexistent',['a'=>1]));
t(fn()=>call_user_func_array('A::nope',['a'=>1]));
t(fn()=>call_user_func_array(['A','nope'],['a'=>1]));
t(fn()=>call_user_func_array([new A,'nope'],['a'=>1]));
t(fn()=>call_user_func_array('Nope::m',['a'=>1]));
t(fn()=>call_user_func_array(new A,['a'=>1]));
t(fn()=>call_user_func_array(5,['a'=>1]));
t(fn()=>call_user_func_array([1,2,3],['a'=>1]));
t(fn()=>call_user_func_array([new A],['a'=>1]));
t(fn()=>call_user_func_array('',['a'=>1]));
t(fn()=>call_user_func_array(null,['a'=>1]));
t(fn()=>call_user_func_array([new A,'pr'],['a'=>1]));
t(fn()=>call_user_func_array([new A,'pv'],['a'=>1]));
t(fn()=>call_user_func_array('A::m',['a'=>1]));
t(fn()=>call_user_func_array(['A','m'],['a'=>1]));
t(fn()=>(new A)->inPr());
t(fn()=>(new A)->inPv());
t(fn()=>B::inS());
t(fn()=>(new B)->par());
t(fn()=>(new B)->par2());
t(fn()=>(new B)->par3());
t(fn()=>(new B)->slf());
t(fn()=>(new B)->slf2());
t(fn()=>(new B)->sta());
t(fn()=>(new B)->am());
t(fn()=>(new B)->am2());
t(fn()=>(new B)->am3());
t(fn()=>(new B)->prOut());
t(fn()=>(new B)->pvOut());
t(fn()=>call_user_func_array([new B,'s'],['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array('B::s',['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array('\\B::s',['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array('\\f',['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array('F',['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array(['b','S'],['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array([new B,'M'],['b'=>5,'a'=>1]));
t(function(){$c=fn($a,$b=2)=>"c:$a:$b";return [call_user_func_array([$c,'__invoke'],['b'=>5,'a'=>1]),call_user_func_array([$c,'call'],['newThis'=>new A,'a'=>1])];});
t(function(){$c=function($a,$b=2){return get_class($this).":$a:$b";};return call_user_func_array([$c,'bindTo'],['newThis'=>new A])(1);});
t(function(){$c=function($a,$b=2){return get_class($this).":$a:$b";};return call_user_func_array([$c,'bindTo'],['newThis'=>new A,'newScope'=>'A'])(1,3);});
t(function(){$c=function($a,$b=2){return get_class($this).":$a:$b";};return call_user_func_array('Closure::bind',['closure'=>$c,'newThis'=>new B])(1);});
t(function(){$c=Closure::fromCallable('f');return call_user_func_array($c,['b'=>5,'a'=>1]);});
t(function(){$c=Closure::fromCallable([new B,'m']);return call_user_func_array($c,['b'=>5,'a'=>1]);});
t(function(){$c=call_user_func_array('Closure::fromCallable',['callback'=>'f']);return $c(1);});
t(fn()=>e());

