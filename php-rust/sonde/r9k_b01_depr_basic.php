<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
#[\Deprecated] function d0($a=1){return "d0:$a";}
#[\Deprecated("use x")] function d1($a=1){return "d1:$a";}
#[\Deprecated(message:"msg",since:"2.0")] function d2(){return func_get_args();}
#[\Deprecated(since:"3.1")] function d3(&$r){$r++;return $r;}
#[Deprecated] function d4(){static $n=0;return ++$n;}
#[\Deprecated] function &d5(array &$a){return $a[0];}
#[\Deprecated] function d6(int $n){return $n<=0?0:$n+d6($n-1);}
#[\Deprecated] function d7(){yield 1;yield 2;return 3;}
#[\Deprecated] function d8():never{throw new LogicException("never");}
#[\Deprecated] function d9():void{echo "(void)";}
#[\Deprecated] function d10(){return __FUNCTION__.":".__LINE__;}
#[\Deprecated] function d11(){return array_map(fn($f)=>$f['function'],debug_backtrace());}
#[\Deprecated] function d12($x){return compact('x')+get_defined_vars();}
const MSG="cm";
#[\Deprecated(MSG)] function d13(){return 13;}
#[\Deprecated("a"."b",since:"1"."2")] function d14(){return 14;}
#[\Deprecated(null,"9")] function d15(){return 15;}
#[\Deprecated("")] function d16(){return 16;}
#[Other,\Deprecated("grp")] function d17(){return 17;}
#[Other] #[\Deprecated("two")] function d18(){return 18;}
#[\DEPRECATED] function d19(){return 19;}
#[\Deprecated] function d20(int ...$v){return array_sum($v);}
t(fn()=>d0());
t(fn()=>d0(5));
t(fn()=>d1());
t(fn()=>d2(1,2));
t(function(){$x=1;$r=d3($x);return [$r,$x];});
t(fn()=>[d4(),d4()]);
t(function(){$a=[1,2];$r=&d5($a);$r=9;return $a;});
t(fn()=>d6(3));
t(function(){$g=d7();$o=[];foreach($g as $v)$o[]=$v;return [$o,$g->getReturn()];});
t(function(){$g=d7();return get_class($g);});
t(fn()=>d8());
t(fn()=>d9());
t(fn()=>d10());
t(fn()=>d11());
t(fn()=>d12(4));
t(fn()=>d13());
t(fn()=>d14());
t(fn()=>d15());
t(fn()=>d16());
t(fn()=>d17());
t(fn()=>d18());
t(fn()=>d19());
t(fn()=>d20(1,2,3));
t(fn()=>@d0());
t(fn()=>call_user_func('d0',2));
t(fn()=>call_user_func_array('d1',['a'=>3]));
t(fn()=>array_map('d0',[1,2]));
t(function(){$f='d0';return $f(7);});
t(function(){$f=d0(...);return $f(8);});
t(fn()=>d0(a:9));
t(fn()=>d6("x"));
t(fn()=>function_exists('__phpr_deprecated'));
t(fn()=>is_callable('d0'));
t(fn()=>(new ReflectionFunction('d0'))->isDeprecated());
t(fn()=>count((new ReflectionFunction('d2'))->getAttributes()));
t(fn()=>(new ReflectionFunction('d2'))->getAttributes()[0]->getArguments());
t(fn()=>(new ReflectionFunction('d2'))->getAttributes()[0]->getName());
t(function(){$old=error_reporting(E_ALL&~E_USER_DEPRECATED&~E_DEPRECATED);$r=d0();error_reporting($old);return $r;});
