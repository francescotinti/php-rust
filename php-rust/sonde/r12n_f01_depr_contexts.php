<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

$GLOBALS['n']=0;$GLOBALS['msgs']=[];
set_error_handler(function($n,$s,$f,$l){$GLOBALS['n']++;return true;});
#[\Deprecated] function dp($a=1){return "dp$a";}
#[\Deprecated] function dgen2($a){$x=yield $a;yield $x;}
#[\Deprecated] function dthrow(){throw new RuntimeException('dt');}
class DD{ public $l=[]; #[\Deprecated] function __construct(public $v=0){} #[\Deprecated] function m($x){$this->l[]=$x;return $this;} #[\Deprecated] static function mk($v){return new static($v);}
 #[\Deprecated] function __destruct(){echo "[d{$this->v}]";} #[\Deprecated] function __toString(){return "S{$this->v}";} #[\Deprecated] function __get($n){return "g$n";}
 #[\Deprecated] function cnt(){return count($this->l);} }
function usesDefault($o=new DD(5)){return $o->v;}
function withStatic(){static $s=null;$s??=dp(7);return $s;}
t(function(){$g=(function(){yield dp(1);$x=yield dp(2);yield dp($x);})();$r=[$g->current()];$g->next();$r[]=$g->current();$r[]=$g->send('z');return $r;});
t(function(){$g=dgen2(1);$r=[$g->current(),$g->send(5)];return $r;});
t(function(){$g=(function(){yield from dgen2(3);return dp(4);})();foreach($g as $v);return $g->getReturn();});
t(function(){$f=new Fiber(function(){$a=dp(1);$b=Fiber::suspend($a);return dp($b);});$r=$f->start();$f->resume('q');return [$r,$f->getReturn()];});
t(function(){$f=new Fiber(fn()=>dp(Fiber::suspend(dp(0))));$r=$f->start();$f->resume(9);return [$r,$f->getReturn()];});
t(function(){$f=new Fiber('dp');$f->start(3);return $f->getReturn();});
t(function(){try{dthrow();}catch(RuntimeException $e){return $e->getMessage().dp(1);}finally{dp(2);}});
t(function(){try{return dp(1);}finally{dp(2);}});
t(function(){$r=[];foreach([1,2] as $v){$r[]=dp($v);if($v==1)continue;break;}return $r;});
t(function(){$a=[1,2,3];foreach($a as &$v){$v=dp($v);}unset($v);return $a;});
t(fn()=>match(dp(1)){ 'dp1'=>dp(2), default=>dp(3)});
t(fn()=>dp(1) ?: dp(2));
t(fn()=>null ?? dp(2));
t(fn()=>[dp(1),...[dp(2)],'k'=>dp(3)]);
t(fn()=>"a{=dp(1)}b".dp(2));
t(fn()=>usesDefault());
t(fn()=>[withStatic(),withStatic()]);
t(fn()=>(new DD(1))->m(dp(1))->m(dp(2))->cnt());
t(fn()=>DD::mk(3)->v);
t(fn()=>(string)new DD(4));
t(fn()=>(new DD(4))->zzz);
t(function(){$o=new DD(6);unset($o);return 'u';});
t(function(){$o=new DD(1);$c=clone $o;return $c->v;});
t(fn()=>str_repeat(dp(1),2));
t(fn()=>array_map(fn($x)=>dp($x),[1,2]));
t(fn()=>array_map('dp',[1,2]));
t(function(){$a=[2,1];usort($a,function($x,$y){dp();return $x<=>$y;});return $a;});
t(fn()=>call_user_func_array('dp',['a'=>5]));
t(fn()=>call_user_func_array('call_user_func_array',['dp',['a'=>6]]));
t(function(){$x=dp(...);$y=$x(...);return $y(8);});
t(function(){$r='';for($i=0;$i<50;$i++){$r=dp($i);}return $r;});
t(function(){$s=0;$f=function($n) use(&$f,&$s){if($n>0){dp();$f($n-1);}$s++;};$f(20);return $s;});
t(function(){extract(['v'=>dp(1)]);return compact('v');});
t(function(){$a=['k'=>1];$a[dp(1)]=dp(2);$a['k']+=strlen(dp(3));return $a;});
t(function(){$o=new stdClass;$o->{dp(1)}=dp(2);return (array)$o;});
t(function(){list($a,$b)=[dp(1),dp(2)];return $a.$b;});
t(function(){static $z;$z=dp(1);return isset($z)&&dp(2);});
t(function(){$c=fn()=>dp(5);return $c();});
t(function(){return (function(){return dp(func_get_arg(0));})(3);});
t(function(){$r=dp(1);register_shutdown_function(function(){ echo "[sd:".dp('s')."]"; });return $r;});
t(fn()=>$GLOBALS['n']>0);
t(function(){$n0=$GLOBALS['n'];dp();dp();(new DD)->m(1);DD::mk(1);return $GLOBALS['n']-$n0;});
t(function(){$n0=$GLOBALS['n'];$g=dgen2(1);$a=$GLOBALS['n']-$n0;foreach($g as $v);return [$a,$GLOBALS['n']-$n0];});
t(function(){$n0=$GLOBALS['n'];$f=dp(...);$a=$GLOBALS['n']-$n0;$f();$f();return [$a,$GLOBALS['n']-$n0];});
t(function(){$n0=$GLOBALS['n'];is_callable('dp');function_exists('dp');(new ReflectionFunction('dp'))->getName();$c=Closure::fromCallable('dp');return $GLOBALS['n']-$n0;});
t(function(){$n0=$GLOBALS['n'];array_map('dp',[1,2,3]);call_user_func('dp');call_user_func_array('dp',[]);return $GLOBALS['n']-$n0;});
t(function(){$n0=$GLOBALS['n'];@dp();$e=error_reporting(0);dp();error_reporting($e);return $GLOBALS['n']-$n0;});
