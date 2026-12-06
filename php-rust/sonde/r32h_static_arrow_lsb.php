<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

trait T { function tr(){ return (static fn()=>static::class.'/'.self::class.'/'.__CLASS__)(); } static function trs(){ return (static fn()=>static::class)(); } }
enum E: int { case A=1; case B=2; const F = 7;
  function em(){ return (static fn()=>self::F.static::class.count(self::cases()))(); }
  function en(){ return array_map(static fn(E $e)=>$e->name, self::cases()); }
  static function es(){ return (static fn()=>self::from(2)->name)(); } }
class Holder { public $f; function run(...$a){ return ($this->f)(...$a); } static function srun($f){ return $f(); } }
class P { use T; public $h; public $prop;
  static function sm(){ return 'sm:'.static::class; }
  function l1(){ return (static fn()=>static fn()=>static::class)()(); }
  function l2(){ return (static fn()=>(function(){ return static::class; })())(); }
  function l3(){ $h=new Holder; $h->f=static fn()=>static::class.'/'.self::class; return $h->run(); }
  function l4(){ return Holder::srun(static fn()=>static::sm()); }
  function l5(){ $this->prop=static fn($x)=>$x.static::class; return ($this->prop)('v'); }
  function l6(){ foreach($this->g() as $f) return $f(); }
  function g(){ yield static fn()=>static::class.'/'.get_called_class(); }
  function l7(){ $c=function(){ return static fn()=>static::class; }; return $c->bindTo(new L, L::class)()(); }
  function l8(){ $c=function(){ return static fn()=>static::class.'/'.self::class; }; return $c->bindTo(new L)()(); }
  function l9(){ $c=fn()=>static fn()=>static::class; return $c->call(new L)(); }
  function l10(){ return $this->tr().'|'.static::trs().'|'.self::trs().'|'.P::trs(); }
  function l11(){ return E::A->em().'|'.json_encode(E::B->en()).'|'.E::es(); }
  function l12(){ $f=static fn()=>static::class; $g=Closure::bind($f,null,L::class); return $g().'|'.$f(); }
  function l13(){ $f=static fn()=>static::class; $g=$f->bindTo(null,'static'); return $g(); }
  function l14(){ $f=static fn()=>static::class; $g=$f->bindTo(null,new L); return $g(); }
  function l15(){ $a=['b'=>1,'a'=>2]; uksort($a, static fn($x,$y)=>strcmp($x,$y)); return $a; }
  function l16(){ $a=[1,2,3]; array_walk($a, static function(&$v,$k){ $v=$v*2; }); $b=[1,2]; array_walk($b, static fn(&$v)=>$v++); return [$a,$b]; }
  function l17(){ return array_reduce([1,2,3], static fn($c,$i)=>$c+$i, 0); }
  function l18(){ return iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1,2,3,4]), static fn($v)=>$v>2), false); }
  function l19(){ return preg_replace_callback('/a/', static fn($m)=>static::class, 'xay'); }
  function l20(){ $f=static fn()=>static::class; return [is_callable($f), $f instanceof Closure, (new ReflectionFunction($f))->getClosureScopeClass()->name]; }
  function l21(){ static $memo; $memo ??= static fn()=>static::class; return $memo(); }
  function l22(){ return (static fn(self $o)=>get_class($o))($this); }
  function l23(){ return (static fn(): static=>new static)()::class; }
  function l24(){ return (static fn(?P $o=null, ...$r)=>count($r).static::class)(null,1,2); }
  function l25(){ return (static fn(int $a, int $b=2)=>$a+$b)(...['b'=>5,'a'=>1]); }
  function l26(){ return call_user_func_array(static fn($a,$b)=>$a.$b.static::class, ['b'=>'y','a'=>'x']); }
  function l27(){ $f=static fn()=>static::class; return $f->__invoke(); }
  function l28(){ return (static fn()=>match(true){ default=>static::sm() })(); }
  function l29(){ try { return (static fn()=>throw new LogicException(static::class))(); } catch(LogicException $e){ return $e->getMessage().'@'.$e->getTrace()[0]['function']; } }
  function l30(){ return (static fn()=>(new class { function z(){ return static::class===self::class; } })->z())(); }
  function l31(){ $x=1; $f=static fn()=>++$x; $f(); return $x; }
  function l32(){ return (static fn()=>P::sm().K::sm().static::sm().self::sm())(); }
  function __get($n){ return (static fn()=>$n.static::class)(); }
  function l33(){ return $this->zzz; }
  function __toString(){ return (static fn()=>'ts'.static::class)(); }
  function l34(){ return (string)$this; }
  function l35(){ $f=static fn()=>static::class; $r=[]; register_shutdown_function(static fn()=>print("#shut ".$f()."\n")); return 1; }
}
class K extends P {}
class L extends K {}
foreach([new P,new K] as $o) for($i=1;$i<=35;$i++){ $m="l$i"; t(get_class($o).$i, fn()=>$o->$m()); }
