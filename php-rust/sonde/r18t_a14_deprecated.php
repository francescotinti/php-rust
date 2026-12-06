<?php
namespace N1{ #[\Attribute] class Deprecated{} #[Deprecated] function nf($a){return $a;} }
namespace {
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function eh(){$GLOBALS['L']=[];set_error_handler(function($n,$s,$f,$l){$GLOBALS['L'][]=$n.':'.$s.'@'.$l;return true;});}
function lg(){restore_error_handler();return $GLOBALS['L'];}
#[\Deprecated] function d0($a,$b=2){return [$a,$b];}
#[\Deprecated("m1",since:"2.0")] function d1(int $a,...$r){return [$a,$r];}
#[\Deprecated(message:"gen")] function dg($a,$b){yield $a;}
#[\Deprecated] function &dr(array &$a){return $a[0];}
#[\Deprecated] function drec($n){return $n?drec($n-1):0;}
function plain(#[\SensitiveParameter] $a){return $a;}
#[\NoDiscard] function nd($a){return $a;}
#[\Attribute] class MyA{}
#[MyA] function oth($a,$b=1){return [$a,$b];}
class DC{#[\Deprecated("ctor")] function __construct(public $a=1){} #[\Deprecated] function m($a,$b){return 1;} #[\Deprecated] static function s(...$r){return $r;} #[\Deprecated] function __invoke($a){return $a;} #[MyA] function o(int $a){return $a;}}
trait TD{#[\Deprecated("tr")] function tm($a){return $a;}} class UT{use TD;}
t(function(){eh();$r=d0(b:1,a:2);return [$r,lg()];});
t(function(){eh();try{$r=d0(b:1);}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();try{$r=d0();}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();$r=d1('5',k:1);return [$r,lg()];});
t(function(){eh();try{$r=d1('x');}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();try{$r=d1(k:1);}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();try{$r=iterator_to_array(dg(1));}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();try{$r=iterator_to_array(dg(b:1));}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();$g=dg(1,2);$l=count($GLOBALS['L']);$r=iterator_to_array($g);return [$r,$l,lg()];});
t(function(){eh();$a=[1];$r=&dr($a);$r=9;return [$a,lg()];});
t(function(){eh();$r=drec(2);return [$r,count(lg())];});
t(function(){eh();$r=[plain(1),nd(2),oth(3),oth(b:1,a:2)];return [$r,lg()];});
t(function(){eh();try{$r=oth(b:1);}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();$r=\N1\nf(1);return [$r,lg()];});
t(function(){eh();$r=new DC(a:5);return [$r->a,lg()];});
t(function(){eh();$r=new DC(...['a'=>5]);return [$r->a,lg()];});
t(function(){eh();try{$r=new DC(z:5);}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();try{$r=(new DC)->m(b:5);}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();$r=DC::s(k:1,j:2);return [$r,lg()];});
t(function(){eh();$o=new DC;$l=count($GLOBALS['L']);$r=call_user_func_array($o,['a'=>4]);return [$r,$l,lg()];});
t(function(){eh();$r=call_user_func_array('d0',['b'=>1,'a'=>2]);return [$r,lg()];});
t(function(){eh();try{$r=call_user_func_array('d0',['b'=>1]);}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();try{$r=call_user_func_array('d0',[]);}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();$r=array_map('d0',[1,2]);return [$r,lg()];});
t(function(){eh();$f=d0(...);$l=count($GLOBALS['L']);$r=$f(1);return [$r,$l,lg()];});
t(function(){eh();$f='d0';$r=$f(...['b'=>3,'a'=>1]);return [$r,lg()];});
t(function(){eh();$r=(new UT)->tm(a:1);return [$r,lg()];});
t(function(){eh();try{$r=(new DC)->o(a:'x');}catch(Error $e){$r=$e->getMessage();}return [$r,lg()];});
t(function(){eh();$r=@d0(1);return [$r,lg()];});
t(function(){set_error_handler(function($n,$s){throw new Exception('T:'.$s);});try{return d0(1);}finally{restore_error_handler();}});
t(function(){set_error_handler(function($n,$s){restore_error_handler();return d0(7)[0]>0;});$r=d0(1);return $r;});
t(function(){eh();$r=usort_d();return [$r,count(lg())];});
function usort_d(){$a=[2,1,3];usort($a,dcmp(...));return $a;}
#[\Deprecated] function dcmp($a,$b){return $a<=>$b;}
t(function(){eh();$r=array_map(fn($a)=>$a->getName(),(new ReflectionFunction('d1'))->getAttributes());return [$r,(new ReflectionFunction('d1'))->isDeprecated(),lg()];});
}
