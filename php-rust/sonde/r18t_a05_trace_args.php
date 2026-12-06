<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function bt(){return implode(' < ',array_map(fn($f)=>$f['function'].'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice(debug_backtrace(),1,-2)));}
function u1($a,$b){unset($a);return bt();}
function u2($a,$b=5){unset($b);return bt();}
function u3($a,...$r){unset($a);return bt();}
function u4($a,...$r){unset($r);return bt();}
function u5($a){unset($a);throw new Exception('e');}
function u6($a,$b=2,$c=3){return bt();}
function u7($a=1,$b=2){return x(func_get_args()).'|'.func_num_args().'|'.bt();}
function u8(&$a,$b){unset($a);return bt();}
function u9($a){$a=null;return bt();}
function u10($a,$b){extract(['a'=>9]);return bt();}
function boom(){throw new Exception('d');}
function dz($a,$b=FOO_UNDEF,$c=3){return 1;}
function dn($a=new ArrayObject([1]),$b=2){return bt();}
class D{function __construct(public $p=1){} static function mk($a,$b=self::NOPE){return 1;}}
function g1($a,$b=2){unset($a);yield bt();}
function v1(...$r){return bt();}
function wr($a,$b=2){return $a[5].bt();}
t(fn()=>u1(1,2));
t(fn()=>u2(1));
t(fn()=>u2(1,2));
t(fn()=>u3(1,2,3));
t(fn()=>u4(1,2,3));
t(fn()=>u5(7));
t(fn()=>u6(1));
t(fn()=>u6(1,c:9));
t(fn()=>u6(c:9,a:1));
t(fn()=>u7());
t(fn()=>u7(b:5));
t(fn()=>u7(1));
t(function(){$v=1;return u8($v,2);});
t(fn()=>u9(4));
t(fn()=>u10(1,2));
t(fn()=>dz(1));
t(fn()=>dz(1,c:5));
t(fn()=>dz(c:5,a:1));
t(fn()=>dn());
t(fn()=>dn(b:3));
t(fn()=>D::mk(1));
t(fn()=>D::mk(a:1));
t(fn()=>g1(1)->current());
t(fn()=>g1(1,2)->current());
t(fn()=>g1(b:2,a:1)->current());
t(fn()=>v1());
t(fn()=>v1(1,k:2));
t(fn()=>v1(...['k'=>1,'j'=>null]));
t(function(){set_error_handler(function($n,$s){throw new ErrorException($s);});try{return wr('ab');}finally{restore_error_handler();}});
t(function(){$r='';set_error_handler(function($n,$s)use(&$r){$r=$s.'|'.bt();return true;});wr('ab',b:3);restore_error_handler();return $r;});
t(function(){$r='';set_error_handler(function($n,$s)use(&$r){$r=$s.'|'.x(array_map(fn($f)=>$f['args']??'-',array_slice(debug_backtrace(),1,2)));return true;});u6(1,c:$undef);restore_error_handler();return $r;});
t(fn()=>call_user_func_array('u1',[1,2]));
t(fn()=>call_user_func_array('u6',['c'=>1,'a'=>2]));
t(fn()=>call_user_func('u2',1));
t(fn()=>array_map('u2',[1])[0]);
t(fn()=>(new ReflectionFunction('u1'))->invoke(1,2));
t(function(){try{u5(3);}catch(Exception $e){return $e->getTraceAsString();}});
t(function(){try{dz(c:5,a:1);}catch(Error $e){return preg_replace('/\S*\/(\w+\.php)/','$1',$e->getTraceAsString());}});
