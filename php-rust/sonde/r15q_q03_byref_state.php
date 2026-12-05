<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

function r1(&$a,$b,$c=0){$a="A";return [$a,$b,$c];}
function r2($a,&$b,$c){$b="B";return [$a,$b,$c];}
function r3(int $a,&$b,$c){$b="B";return [$a,$b,$c];}
function r4($a,&...$r){foreach($r as &$x)$x="R";return [$a,$r];}
function r5(&$a,int ...$r){$a="A";return [$a,$r];}
class R{function m($a,&$b,$c){$b="B";return [$a,$b,$c];} static function s(&$a,$b){$a="A";return [$a,$b];} function __invoke($a,&$b,$c){$b="I";return [$a,$b,$c];}
 function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];}}
function w(callable $f){$e=[];set_error_handler(function($n,$s)use(&$e){$e[]=$s;return true;});try{$r=$f();}catch(Throwable $x){$r=get_class($x).":".$x->getMessage();}finally{restore_error_handler();}return [$r,$e];}
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r2',['c'=>3,'b'=>&$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r2',['c'=>3,'b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r2',['b'=>&$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r2',['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r2',[1,'b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r2',[1,$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r3',['a'=>'z','b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r3',['b'=>$x,'c'=>'z']);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r3',['a'=>'z','b'=>&$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r3',['c'=>1,'a'=>'z','b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r4',['k'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r4',['k'=>&$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r4',['a'=>0,'k'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r4',['a'=>0,'k'=>&$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r5',['a'=>$x,'k'=>'z']);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r5',['k'=>'z']);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('r5',['k'=>'5','a'=>&$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array([new R,'m'],['c'=>3,'b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array([new R,'m'],['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array([new R,'zz'],['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array(['R','zz'],['b'=>$x,'q'=>2]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('R::s',['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array('R::s',['b'=>2,'a'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array(new R,['c'=>3,'b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array(new R,['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=call_user_func_array([new R,'__invoke'],['b'=>$x,'a'=>1]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$f=function($a,&$b,$c){$b="C";return [$a,$b,$c];};$r=call_user_func_array($f,['c'=>3,'b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$f=function($a,&$b,$c){$b="C";return [$a,$b,$c];};$r=call_user_func_array($f,['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$f=function($a,&$b,$c){$b="C";return [$a,$b,$c];};$r=$f(...['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$f=function($a,&$b,$c){$b="C";return [$a,$b,$c];};$r=$f(...['c'=>1,'b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$f=r2(...);$r=call_user_func_array($f,['c'=>3,'b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$f=(new R)->m(...);$r=call_user_func_array($f,['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$f=R::s(...);$r=call_user_func_array($f,['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=r2(...['c'=>3,'b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=r2(...['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=(new R)->m(...['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=R::s(...['b'=>$x]);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=r1(b:1,a:$x);return [$r,$x];}));
t(fn()=>w(function(){$x=1;$r=r2(c:1,b:$x);return [$r,$x];}));
t(fn()=>w(function(){$r=r2(c:1,b:$und);return [$r,$und];}));
t(fn()=>w(function(){$r=r2(b:$und);return [$r,isset($und)];}));
t(fn()=>w(function(){$r=call_user_func_array('r2',['b'=>$und]);return [$r,isset($und)];}));
