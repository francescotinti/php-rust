<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { public $tag='p'; const X='PX'; static $sp='Psp';
  function im(){return 'im:'.static::class;}
  static function sm(){return 'sm:'.static::class;}
  function a1(){ return (static fn()=>static::class.'/'.self::class.'/'.self::X.'/'.static::X.'/'.static::$sp)(); }
  function a2(){ return (static fn()=>fn()=>static::sm())()(); }
  function a3(){ return (static fn()=>(fn()=>(fn()=>$this->tag)())())(); }
  function a4(){ return (static fn()=>function(){ return $this->tag; })()(); }
  function a5(){ return (fn()=>static fn()=>static::class)()(); }
  function a6(){ return (fn()=>(static fn()=>$this->tag))()(); }
  function a7(){ return array_map(static fn($x)=>$x.static::class, [1,2]); }
  function a8(){ $a=[3,1,2]; usort($a, static fn($x,$y)=>$x<=>$y); return $a; }
  function a9(){ return array_values(array_filter([1,2,3,4], static fn($x)=>$x%2==0)); }
  function a10(){ $f=static fn()=>static::class; $g=@Closure::bind($f,$this); return $g? $g():'null'; }
  function a11(){ $f=static fn()=>static::class; $g=$f->bindTo($this); return $g? $g():'null'; }
  function a12(){ $f=static fn()=>static::class; $g=$f->bindTo(null, K::class); return $g? $g():'null'; }
  function a13(){ $f=static fn()=>42; return $f->call($this); }
  function a14(){ $f=static fn()=>self::sm(); return $f(); }
  function a15(){ $f=static fn()=>parent::class; return $f(); }
  function a16(){ $f=static fn()=>self::im(); return $f(); }
  function a17(){ $f=static fn()=>static::im(); return $f(); }
  function a18(){ $f=static fn()=>P::im(); return $f(); }
  function a19(){ $f=static fn()=>$this; return $f(); }
  function a20(){ $r=new ReflectionFunction(static fn()=>1); return [$r->isStatic(), $r->getClosureThis()===null, $r->getClosureScopeClass()?->name]; }
  function a21(){ $r=new ReflectionFunction(fn()=>1); return [$r->isStatic(), $r->getClosureThis()===$this, $r->getClosureScopeClass()?->name]; }
  function a22(){ $v=5; $f=static fn&($x)=>$x; return 1; }
  function a23(){ $f=static fn()=>yield static::class; foreach($f() as $v) return $v; }
  function a24(){ $f=static fn()=>new static; return get_class($f()); }
  function a25(){ $f=static fn()=>new self; return get_class($f()); }
  function a26(){ $f=static fn()=>get_called_class(); return $f(); }
  function a27(){ $f=static fn()=>func_get_args(); return $f(1,2); }
  function a28(){ $f=static fn()=>static::sm(...); return $f()(); }
  function a29(){ $f=static fn()=>self::sm(...); return $f()(); }
  function a30(){ $f=static fn()=>$this->im(...); return $f()(); }
  function a31(){ $f=static fn()=>(new static)->im(); return $f(); }
  function a32(){ $x=7; $f=static fn()=>$x+1; return $f(); }
  function a33(){ return (static fn()=>get_class())(); }
  function a34(){ $f=static fn()=>1; return var_export($f instanceof Closure,true); }
  function a35(){ $f=static fn()=>static::class; return call_user_func($f).call_user_func_array($f,[]); }
  function a36(){ $f=static fn()=>static::class; $g=Closure::fromCallable($f); return $g(); }
  function a37(){ $f=static fn()=>static::class; $g=$f(...); return $g(); }
  function a38(){ $f=static fn()=>static::class; $g=@$f->bindTo(new K, K::class); return $g? $g():'null'; }
  function a39(){ $f=static fn()=>static::class; $g=$f->bindTo(null, null); return $g? $g():'null'; }
  function a40(){ $f=static fn()=>static::class; $g=$f->bindTo(null); return $g? $g():'null'; }
}
class K extends P { const X='KX'; static $sp='Ksp'; }
foreach([new P,new K] as $o) for($i=1;$i<=40;$i++){ $m="a$i"; t(get_class($o).$i, fn()=>$o->$m()); }
