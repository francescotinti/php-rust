<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
function g($a,$b=2){yield $a;yield $b;return "$a$b";}
function gr(&$a,$b=1){$a+=$b;yield $a;}
class Q{public $v=10; private $pv=20;
 function clo(){return function($a,$b=1){return [$this->v,$this->pv,$a,$b];};}
 static function sclo(){return static function($a,$b=1){return [static::class,self::class,$a,$b];};}
 function gen($a,$b=1){yield $this->v+$a+$b;}
 function arrow(){$k=5;return fn($a,$b=1)=>[$k,$this->pv,$a,$b];}
}
class Q2 extends Q{}
function mk(){$n=0;return function($a,$b=1)use(&$n){$n+=$a*$b;return $n;};}
function sv($a,$b=0){static $s=0;$s+=$a+$b;return $s;}
t(fn()=>iterator_to_array(call_user_func_array('g',['b'=>5,'a'=>6])));
t(function(){$gen=call_user_func_array('g',['b'=>5,'a'=>6]);foreach($gen as $_);return $gen->getReturn();});
t(fn()=>iterator_to_array(call_user_func_array('g',['b'=>5])));
t(function(){$x=1;$gen=call_user_func_array('gr',['b'=>5,'a'=>&$x]);$c=$gen->current();return [$c,$x];});
t(fn()=>call_user_func_array((new Q)->clo(),['b'=>5,'a'=>6]));
t(fn()=>call_user_func_array(Q2::sclo(),['b'=>5,'a'=>6]));
t(fn()=>iterator_to_array(call_user_func_array([new Q,'gen'],['b'=>5,'a'=>6])));
t(fn()=>call_user_func_array((new Q)->arrow(),['b'=>5,'a'=>6]));
t(function(){$c=mk();call_user_func_array($c,['b'=>5,'a'=>6]);return call_user_func_array($c,['a'=>1]);});
t(fn()=>[call_user_func_array('sv',['b'=>5,'a'=>6]),call_user_func_array('sv',['a'=>1]),sv(1)]);
t(function(){$c=(new Q)->clo();$c2=Closure::bind($c,new Q2,Q::class);return $c2(...['b'=>5,'a'=>6]);});
t(function(){$c=(new Q)->clo()->bindTo(new Q2,Q::class);return call_user_func_array($c,['b'=>5,'a'=>6]);});
t(function(){$c=Closure::fromCallable('g');return iterator_to_array($c(...['b'=>5,'a'=>6]));});
t(function(){$c=Closure::fromCallable([new Q,'gen']);return iterator_to_array($c(...['b'=>5,'a'=>6]));});
t(function(){$c=(new Q)->gen(...);return iterator_to_array(call_user_func_array($c,['b'=>5,'a'=>6]));});
t(function(){$c=strlen(...);return call_user_func_array($c,['string'=>'abc']);});
t(function(){$c=str_replace(...);return $c(...['subject'=>'abc','search'=>'b','replace'=>'X']);});
t(function(){$c='str_pad';return $c(...['string'=>'a','length'=>3,'pad_string'=>'-']);});
t(function(){$c='str_pad';return $c(...['length'=>3,'string'=>'a']);});
t(function(){$c=fn(...$r)=>$r;return $c(...['a'=>1,'b'=>2]);});
t(function(){$c=fn(...$r)=>$r;return call_user_func_array($c,[1,'a'=>1,'b'=>2]);});
t(function(){$c=function(){return func_get_args();};return call_user_func_array($c,['a'=>1]);});
t(function(){$c=function($x){return func_get_args();};return call_user_func_array($c,['x'=>1,'y'=>2]);});
t(function(){$c=[new Q,'clo'];$i=call_user_func_array($c,[]);return call_user_func_array([$i,'__invoke'],['b'=>5,'a'=>6]);});
t(function(){$i=(new Q)->clo();return call_user_func_array([$i,'call'],[new Q,'a'=>6]);});
t(function(){$i=(new Q)->clo();return $i->__invoke(...['b'=>5,'a'=>6]);});
t(function(){$f=function($a,$b=1){return yield $a+$b;};$g=$f(...['b'=>5,'a'=>6]);return $g->current();});
t(fn()=>call_user_func_array('call_user_func_array',['callback'=>'g','args'=>['a'=>1]])->current());
t(fn()=>call_user_func_array('call_user_func_array',['sv',['a'=>1,'b'=>1]]));
t(fn()=>call_user_func_array('call_user_func',['sv','a'=>1]));
t(fn()=>call_user_func_array('call_user_func',['sv',1,1]));
t(fn()=>array_map(fn($p)=>call_user_func_array('sv',$p),[['a'=>0],['b'=>0,'a'=>0],[0]]));
t(function(){$a=[['a'=>3],['a'=>1]];usort($a,fn($p,$q)=>call_user_func_array(fn($a,$b)=>$a<=>$b,['b'=>$q['a'],'a'=>$p['a']]));return $a;});
t(function(){$o=[];array_walk($o2=[1,2],function($v,$k)use(&$o){$o[]=call_user_func_array(fn($a,$b)=>"$a$b",['b'=>$k,'a'=>$v]);});return $o;});
