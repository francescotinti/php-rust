<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class X { private function px(){ return 'px:'.get_class($this); } private static function sx(){ return 'sx:'.static::class; } function pub(){ return 'pub:'.static::class; } }
class Y extends X { private function px(){ return 'py'; } }
class Z { function __call($n,$a){ return "Zcall:$n"; } static function __callStatic($n,$a){ return "Zcs:$n"; } }
class W { static function mk(){ return [
 'self_px'=>function(){ return self::px(...); }, 'static_px'=>function(){ return static::px(...); }, 'self_sx'=>function(){ return self::sx(...); }, 'static_sx'=>function(){ return static::sx(...); },
 'this_px'=>function(){ return $this->px(...); }, 'self_pub'=>function(){ return self::pub(...); }, 'fc_arr'=>function(){ return Closure::fromCallable([$this,'px']); }, 'fc_self'=>function(){ return Closure::fromCallable([self::class,'sx']); },
 'self_no'=>function(){ return self::nope(...); }, 'static_no'=>function(){ return static::nope(...); }, 'this_no'=>function(){ return $this->nope(...); },
 'a_self_px'=>fn()=>self::px(...), 'a_static_sx'=>fn()=>static::sx(...), 'a_this_px'=>fn()=>$this->px(...), 'a_nested'=>fn()=>(fn()=>(fn()=>self::px(...))())(),
]; } }
$mk = W::mk();
foreach($mk as $n=>$f) foreach([['X','X'],['Y','X'],['Y','Y'],['X',null],[null,'X'],[null,'Y'],['Z','Z'],[null,'Z'],['X','W'],[null,'W'],['Z','X'],['Y','static']] as [$o,$sc]) {
  t("$n.".($o??'-').".".($sc??'-'), function() use($f,$o,$sc){ $obj=$o?new $o:null; $b = $sc===null ? @Closure::bind($f,$obj) : @Closure::bind($f,$obj,$sc); if(!$b) return 'nobind'; $c=$b(); $r=[$c()]; $rf=new ReflectionFunction($c); $r[]=$rf->getName(); $r[]=$rf->getClosureScopeClass()?->name; $r[]=$rf->getClosureThis()?get_class($rf->getClosureThis()):null; return $r; });
}
