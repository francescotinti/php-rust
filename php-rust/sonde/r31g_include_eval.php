<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class C { private function pv(){return 'pv';} private static function ps(){return 'ps';} function im(){return 'im';}
  function ev($code){ return eval($code); }
  static function sev($code){ return eval($code); }
  function inc($f){ return include $f; }
  function __get($n){ return match($n){ 'a'=>self::pv(...), 'b'=>static::ps(...), 'c'=>$this->pv(...), 'd'=>Closure::fromCallable([$this,'pv']), 'e'=>Closure::fromCallable('C::im') }; }
  function __toString(){ return (self::pv(...))().(static::im(...))(); }
  function __destruct(){ echo '[d:',(self::pv(...))(),(static::im(...))(),($this->pv(...))(),']'; }
  public $h { get => self::pv(...); }
  public $h2 { get { return $this->pv(...); } }
  public $h3 { get => static::im(...); }
}
file_put_contents(__DIR__.'/x/inc1.php', '<?php return [self::pv(...), static::ps(...), $this->pv(...), Closure::fromCallable([$this,"pv"]), C::im(...), Closure::fromCallable("C::pv")];');
file_put_contents(__DIR__.'/x/inc2.php', '<?php return [C::ps(...)];');
file_put_contents(__DIR__.'/x/inc3.php', '<?php return [C::im(...)];');
foreach(['return self::pv(...);','return static::ps(...);','return $this->pv(...);','return Closure::fromCallable([$this,"pv"]);','return C::im(...);','return Closure::fromCallable("C::pv");','return C::nope(...);','return [$this,"pv"](...);','return "C::ps"(...);'] as $i=>$code){ t("ev$i", fn()=>(new C)->ev($code)()); t("sev$i", fn()=>C::sev($code)()); t("gev$i", fn()=>(eval($code))()); }
t('inc1', fn()=>array_map(fn($f)=>$f(), (new C)->inc(__DIR__.'/x/inc1.php')));
t('inc2', fn()=>array_map(fn($f)=>$f(), include __DIR__.'/x/inc2.php'));
t('inc3', fn()=>array_map(fn($f)=>$f(), include __DIR__.'/x/inc3.php'));
foreach(['a','b','c','d','e'] as $n) t("get$n", fn()=>(new C)->$n());
foreach(['a','b','c','d','e'] as $n) t("getv$n", function() use($n){ $o=new C; $f=$o->$n; return $f(); });
t('str', fn()=>(string)new C);
t('h', function(){ $o=new C; $f=$o->h; return $f(); });
t('h2', function(){ $o=new C; $f=$o->h2; return $f(); });
t('h3', function(){ $o=new C; $f=$o->h3; return $f(); });
