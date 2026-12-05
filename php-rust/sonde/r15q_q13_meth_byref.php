<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

class MB{function m($a,&$b,$c){$b="M";return [$a,$b,$c];} static function s(int $a,&$b,$c){$b="S";return [$a,$b,$c];} function __construct(public $a=0,&$b=null,$c=0){$b="K";}
 function v($a,&...$r){foreach($r as &$x)$x="V";return $a;} function g(int $a,&$b,$c){yield 1;}}
function fr(){return 5;}
function q($f){$e=[];set_error_handler(function($n,$s)use(&$e){$e[]=$s;return true;});try{$r=$f();}catch(Throwable $x){$r=get_class($x).":".preg_replace('/, called in.*| in \/.*? on line \d+/','',$x->getMessage());}finally{restore_error_handler();}return [$r,$e];}
t(fn()=>q(function(){$x=1;$r=(new MB)->m(a:1,b:$x);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=(new MB)->m(c:1,b:$x);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=(new MB)->m(c:1,b:$x,a:2);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=MB::s(a:1,b:$x);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=MB::s(a:"z",b:$x);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=MB::s(c:1,b:$x);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=MB::s(c:1,b:$x,a:"7");return [$r,$x];}));
t(fn()=>q(function(){$x=1;$o=new MB(c:1,b:$x);return [$x];}));
t(fn()=>q(function(){$x=1;$o=new MB(...['c'=>1,'b'=>&$x]);return [$x];}));
t(fn()=>q(function(){$x=1;$o=new MB(...['c'=>1,'b'=>$x]);return [$x];}));
t(fn()=>q(function(){$x=1;$r=(new MB)->v(r:$x);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=(new MB)->v(a:0,r:$x);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=(new MB)->g(a:"z",b:$x);return [is_object($r),$x];}));
t(fn()=>q(function(){$x=1;$r=(new MB)->g(c:"z",b:$x);return [is_object($r),$x];}));
t(fn()=>q(function(){$x=1;$r=(new MB)->g(a:"z",c:1,b:$x);return [is_object($r),$x];}));
t(fn()=>q(function(){$r=(new MB)->m(a:1,b:fr());return $r;}));
t(fn()=>q(function(){$r=(new MB)->m(c:1,b:fr());return $r;}));
t(fn()=>q(function(){$r=MB::s(a:"z",b:fr());return $r;}));
t(fn()=>q(function(){$r=MB::s(c:"z",b:fr());return $r;}));
t(fn()=>q(function(){$r=MB::s(a:"z",c:1,b:fr());return $r;}));
t(fn()=>q(function(){$x=1;$r=call_user_func_array([new MB,'g'],['a'=>'z','b'=>$x]);return [is_object($r),$x];}));
t(fn()=>q(function(){$x=1;$r=call_user_func_array([new MB,'g'],['a'=>'z','b'=>&$x]);return [is_object($r),$x];}));
t(fn()=>q(function(){$x=1;$r=call_user_func_array([new MB,'g'],['c'=>'z','b'=>$x]);return [is_object($r),$x];}));
t(fn()=>q(function(){$x=1;$r=call_user_func_array([new MB,'g'],['a'=>'5','c'=>'z','b'=>$x]);return [is_object($r),$x];}));
t(fn()=>q(function(){$x=1;$r=call_user_func_array('MB::s',['a'=>'z','b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=call_user_func_array('MB::s',['a'=>'5','b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$r=call_user_func_array(['MB','s'],['a'=>'z','b'=>&$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=MB::s(...);$r=$f(...['a'=>'z','b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(float $a,&$b,$c){};$r=call_user_func_array($f,['a'=>'z','b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(float $a,&...$b){return 1;};$r=call_user_func_array($f,['a'=>'z','b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function($z,float $a,&...$b){return 1;};$r=call_user_func_array($f,['a'=>'z','b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(float $a,$z,&...$b){return 1;};$r=call_user_func_array($f,['a'=>'z','b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(float $a,$z,&...$b){return 1;};$r=call_user_func_array($f,['a'=>'1','b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(float $a,$z,&...$b){return 1;};$r=call_user_func_array($f,[1,2,$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(array $a,&$b,$c){};$r=call_user_func_array($f,['a'=>1,'b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(MB $a,&$b,$c){};$r=call_user_func_array($f,['a'=>1,'b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(?int $a,&$b,$c){};$r=call_user_func_array($f,['a'=>null,'b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function($u,int $a,&$b,$c,$d){};$r=call_user_func_array($f,[0,'a'=>[],'b'=>$x]);return [$r,$x];}));
t(fn()=>q(function(){$x=1;$f=function(int $a,&$b,int $c,$d){};$r=call_user_func_array($f,['a'=>1,'b'=>$x,'c'=>'q']);return [$r,$x];}));
