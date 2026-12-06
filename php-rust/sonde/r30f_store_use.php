<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ public $n=0; private function cmp($a,$b){ $this->n++; return $a<=>$b; } public static function scmp($a,$b){ return $b<=>$a; } function __call($n,$a){ return [$n,get_class($this),$a]; } static function __callStatic($n,$a){ return ['cs',$n,$a]; }
 function g($k){ switch($k){ case 1: return self::cmp(...); case 2: return static::cmp(...); case 3: return P::cmp(...); case 4: return Closure::fromCallable(['P','cmp']); case 5: return static::scmp(...); case 6: return self::nope(...); case 7: return Closure::fromCallable([static::class,'nope']); case 8: return Closure::fromCallable('P::scmp'); } } }
class K extends P{}
foreach(range(1,8) as $k) foreach(['P','K'] as $c){
 t(function() use($k,$c){ $o=new $c; $a=[3,1,2]; usort($a,$o->g($k)); return [$a,$o->n]; });
 t(function() use($k,$c){ $o=new $c; return [array_map($o->g($k),[1,2],[2,1]),$o->n]; });
 t(function() use($k,$c){ $o=new $c; $f=$o->g($k); $h=[$f]; unset($o); return [call_user_func($h[0],1,2), call_user_func_array($f,[2,1]), iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1,2]), $f)) ]; });
 t(function() use($k,$c){ $o=new $c; $f=$o->g($k); $g=$o->g($k); return [$f==$g,$f===$g,$f===$f, is_callable($f), $f instanceof Closure]; });
 t(function() use($k,$c){ $o=new $c; $f=$o->g($k); return array_reduce([1,2,3],fn($c2,$x)=>$c2+(is_int($r=$f($x,2))?$r:100),0); });
}
