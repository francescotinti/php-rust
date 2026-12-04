<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
class P{ private function priv($a,$b=1){return "P::priv:$a:$b";} function get(){return $this->priv(...);} function getc(){return [$this,'priv'];}
 static function s($a=1,$b=2){return static::class.":$a:$b";} static function gs(){return static::s(...);} function who($a=1){return static::class."/".get_class($this).":$a";}
 function viaCufa(){return call_user_func_array([$this,'priv'],['b'=>2,'a'=>1]);} function viaSpread(){$f=[$this,'priv'];return $f(...['b'=>2,'a'=>1]);}
 function viaStr(){return call_user_func_array('P::priv',['b'=>2,'a'=>1]);}
 protected static function ps($a,$b=1){return "ps:".static::class.":$a:$b";} static function gps(){return static::ps(...);}
}
class Q extends P{ private function priv($a,$b=1){return "Q::priv:$a:$b";} }
class R3 extends Q{ static function s($a=1,$b=2){return "R3over:".parent::s($a,$b);} }
class Mg{ function __call($n,$a){return "call:$n:".json_encode($a);} static function __callStatic($n,$a){return "cs:$n:".json_encode($a);} }
abstract class Ab{ static function make($a=1,$b=2){return new static($a,$b);} function __construct(public $a,public $b){} }
class Co extends Ab{}
t(fn()=>(new Q)->get()(...['b'=>2,'a'=>1]));
t(fn()=>call_user_func_array((new Q)->get(),['b'=>2,'a'=>1]));
t(fn()=>(new Q)->get()(1,2));
t(fn()=>(new Q)->viaCufa());
t(fn()=>(new Q)->viaSpread());
t(fn()=>(new Q)->viaStr());
t(fn()=>(new Q)->viaCufa2??null);
t(function(){$f=Q::s(...);return $f(...['b'=>5,'a'=>6]);});
t(function(){$f=Q::s(...);return call_user_func_array($f,['b'=>5]);});
t(function(){$f=Q::gs();return $f(...['b'=>5]);});
t(function(){$f=R3::gs();return $f(...['b'=>5]);});
t(function(){$f=R3::s(...);return call_user_func_array($f,['a'=>5]);});
t(function(){$f=Q::gps();return $f(...['b'=>5,'a'=>0]);});
t(function(){$f=(new Q)->who(...);return $f(...['a'=>5]);});
t(function(){$f=(new R3)->s(...);return $f(...['a'=>5]);});
t(function(){$f=Closure::fromCallable('Q::s');return $f(...['b'=>5]);});
t(function(){$f=Closure::fromCallable(['Q','s']);return call_user_func_array($f,['b'=>5]);});
t(function(){$f=Closure::fromCallable([new Q,'who']);return call_user_func_array($f,['a'=>5]);});
t(fn()=>call_user_func_array('Q::s',['b'=>5]));
t(fn()=>call_user_func_array(['Q','s'],['b'=>5]));
t(fn()=>call_user_func_array([new Q,'s'],['b'=>5]));
t(fn()=>call_user_func_array('\\Q::s',['b'=>5]));
t(fn()=>call_user_func_array(['\\Q','s'],['b'=>5]));
t(fn()=>call_user_func_array('q::S',['B'=>5]));
t(fn()=>call_user_func_array('q::S',['b'=>5]));
t(function(){$f=(new Mg)->zip(...);return $f(...['b'=>5,'a'=>6]);});
t(function(){$f=(new Mg)->zip(...);return call_user_func_array($f,[1,'a'=>6]);});
t(function(){$f=Mg::zap(...);return $f(...['b'=>5,'a'=>6]);});
t(function(){$f=Mg::zap(...);return $f(1,2);});
t(fn()=>get_object_vars(call_user_func_array('Co::make',['b'=>5])));
t(fn()=>get_object_vars(call_user_func_array([Co::class,'make'],['b'=>5,'a'=>0])));
t(function(){$f=Co::make(...);return get_class($f(...['b'=>5]));});
t(function(){$f='Co::make';return get_class($f(...['b'=>5]));});
t(function(){$f=['Co','make'];return get_class($f(...['b'=>5]));});
t(function(){$c='Co';$m='make';return get_class($c::$m(...['b'=>5]));});
t(function(){$o=new Q;$m='who';return $o->$m(...['a'=>5]);});
t(function(){$o=new Q;$m='s';return $o::$m(...['b'=>5]);});
t(function(){$o=new Q;return $o->who(...['a'=>5]);});
t(fn()=>Q::s(...['b'=>5]));
t(fn()=>get_object_vars(new Co(...['b'=>5,'a'=>1])));
t(function(){$c='Co';return get_object_vars(new $c(...['b'=>5,'a'=>1]));});
