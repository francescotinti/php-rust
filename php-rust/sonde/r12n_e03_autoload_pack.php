<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

$GLOBALS['w']=0;
set_error_handler(function($n,$s){ if(str_contains($s,'by reference')) $GLOBALS['w']++; return true;});
spl_autoload_register(function($c){
 if($c==='AL1') eval('class AL1{ static function s($a,&...$r){return count($r);} function m($a,&...$r){return count($r);} static function fx($a,&$b){$b=1;return 1;} }');
 if($c==='AL2') eval('class AL2{ static function s($a,&...$r){return count($r);} }');
 if($c==='AL3') eval('class AL3{ static function s($a,&...$r){return count($r);} function __invoke($a,&...$r){return count($r);} }');
 if($c==='AL4') eval('class AL4 extends AL1{}');
 if($c==='AL5') eval('class AL5{ static function s($a,&$b=null,&...$r){return count($r);} }');
 if($c==='NsA\\AL6') eval('namespace NsA; class AL6{ static function s($a,&...$r){return count($r);} }');
});
function w($f){$GLOBALS['w']=0;$r=$f();return [$r,$GLOBALS['w']];}
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::s',['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::s',['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array(['AL2','s'],['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array(['AL2','s'],['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('\AL3::s',['a'=>0,'n'=>$x,'o'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL4::s',['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL5::s',['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('NsA\AL6::s',['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('al1::S',['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array([new AL1,'M'],['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array([new AL4,'m'],['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array([new AL1,'s'],['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array(new AL3,['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array([new AL3,'__invoke'],['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::s',['a'=>0,'n'=>&$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::s',[0,$x,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::s',[0,&$x,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::s',[0,$x,'n'=>&$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::fx',['b'=>$x,'a'=>0]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::fx',['b'=>&$x,'a'=>0]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array('AL1::fx',[0,'b'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array([AL1::class,'s'],['a'=>0,'n'=>$x,'m'=>$x,'k'=>&$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array(AL1::s(...),['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array((new AL1)->m(...),['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array(Closure::fromCallable('AL1::s'),['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;return call_user_func_array(Closure::fromCallable([new AL1,'m']),['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;$c=function($a,&...$r){return count($r);};return call_user_func_array($c,['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;$c=function($a,&...$r){return count($r);};return call_user_func_array($c->bindTo(new AL1),['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;$c=function($a,&...$r){return count($r);};return call_user_func_array([$c,'__invoke'],['a'=>0,'n'=>$x]);}));
t(fn()=>w(function(){$x=1;$c=static fn($a,&...$r)=>count($r);return call_user_func_array($c,['a'=>0,'n'=>$x,'m'=>$x]);}));
t(fn()=>w(function(){$x=1;$c=fn($a,...$r)=>count($r);return call_user_func_array($c,['a'=>0,'n'=>$x,'m'=>$x]);}));
t(fn()=>w(function(){$x=1;$c=fn(&$a,...$r)=>count($r);return call_user_func_array($c,['n'=>$x,'a'=>$x]);}));
t(fn()=>w(function(){$x=1;$c=fn(&$a,&...$r)=>count($r);return call_user_func_array($c,['n'=>$x,'a'=>$x]);}));
t(fn()=>w(function(){$x=1;$c=fn(&$a,&...$r)=>count($r);$cb=&$c;return call_user_func_array($cb,['n'=>$x,'a'=>&$x]);}));
t(fn()=>w(function(){$x=1;$n='AL1::s';$cb=[&$n];return call_user_func_array($cb[0],['a'=>0,'n'=>$x]);}));
