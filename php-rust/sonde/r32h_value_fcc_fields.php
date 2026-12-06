<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

function gf($a=1){ return "gf$a"; }
class Inv { function __invoke($a='i'){ return "inv$a:".static::class; } }
class P { public $tag='p';
  function im(){ return 'im:'.static::class.':'.get_class($this); }
  static function sm(){ return 'sm:'.static::class; }
  private function pv(){ return 'pv:'.get_class($this); }
  protected function pt(){ return 'pt:'.get_class($this); }
  private static function psm(){ return 'psm:'.static::class; }
  function __call($n,$a){ return "call:$n"; }
  static function __callStatic($n,$a){ return "cs:$n:".static::class; }
  function v($w,$fld){ $o=$this; $q=new P; $k=new K; $cl=function(){ return 'cl:'.get_class($this).':'.static::class; }; $scl=static function(){ return 'scl:'.static::class; }; $inv=new Inv;
    $x = match($w){
      1=>[$this,'im'], 2=>[$o,'pv'], 3=>[$q,'im'], 4=>[$k,'im'], 5=>[$k,'pv'], 6=>[$this,'pt'], 7=>['P','sm'], 8=>'P::sm', 9=>['K','sm'], 10=>'K::sm',
      11=>[static::class,'sm'], 12=>[$this,'sm'], 13=>[$k,'sm'], 14=>'gf', 15=>$cl, 16=>$scl, 17=>$inv, 18=>[$inv,'__invoke'], 19=>[$this,'nope'], 20=>['P','nope'],
      21=>'P::nope', 22=>['P','psm'], 23=>'P::psm', 24=>[$this,'psm'], 25=>'strlen', 26=>[$this,'IM'], 27=>['p','SM'], 28=>'\\P::sm', 29=>[$this,'parent::im'], 30=>'K::psm',
      31=>[$k,'psm'], 32=>fn()=>'ar:'.get_class($this), 33=>static fn()=>'sar:'.static::class, 34=>$this->im(...), 35=>P::sm(...), 36=>[new U,'um'], 37=>['U','us'], 38=>[new U,'upv'], 39=>'U::upv', 40=>[$k,'kpv'],
    };
    $f=$x(...); $r=new ReflectionFunction($f);
    return match($fld){ 0=>$w===25? $f('abc') : $f(), 1=>$r->getName(), 2=>$r->isStatic(), 3=>($t=$r->getClosureThis())? get_class($t):null, 4=>$r->getClosureScopeClass()?->name, 5=>$r->getClosureCalledClass()?->name };
  }
  static function sv($w){ return 1; }
}
class K extends P { private function kpv(){ return 'kpv'; } }
class U { function um(){ return 'um:'.get_class($this); } static function us(){ return 'us:'.static::class; } private function upv(){ return 'upv'; } }
foreach([new P,new K] as $o) for($i=1;$i<=40;$i++){ for($fl=0;$fl<6;$fl++) t(get_class($o).$i."f$fl", fn()=>$o->v($i,$fl)); }
