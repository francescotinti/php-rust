<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class S{ public $log=[];
 private function cmp($a,$b){$this->log[]="$a$b";return $a<=>$b;}
 protected function flt($v,$k=null){return $v%2==1;}
 private static function scmp($a,$b){return $b<=>$a;}
 public function __call($n,$a){return [$n,$a];}
 public static function __callStatic($n,$a){return ['S',$n,$a];}
 function go(){ $r=[];
  $a=[3,1,2]; usort($a,$this->cmp(...)); $r[]=$a;
  $a=[3,1,2]; usort($a,self::scmp(...)); $r[]=$a;
  $a=[3,1,2]; usort($a,static::scmp(...)); $r[]=$a;
  $r[]=array_values(array_filter([1,2,3,4,5],$this->flt(...)));
  $r[]=array_values(array_filter([1,2,3,4,5],$this->flt(...),ARRAY_FILTER_USE_BOTH));
  $r[]=array_map($this->nope(...),[1,2]);
  $r[]=array_map(static::snope(...),[1,2]);
  $r[]=array_map(self::snope2(...),[1,2],[3,4]);
  $a=['b'=>1,'a'=>2]; uksort($a,$this->cmp(...)); $r[]=$a;
  $a=[1,2]; array_walk($a,$this->wk(...),'x'); $r[]=$a;
  $r[]=array_reduce([1,2,3],$this->red(...),0);
  $r[]=iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1,2,3,4]),$this->flt(...)),false);
  $r[]=preg_replace_callback('/\d/',$this->pm(...),'a1b2');
  $r[]=call_user_func($this->cmp(...),1,2);
  $r[]=call_user_func_array($this->cmp(...),['b'=>1,'a'=>2]);
  return $r; }
 private function pm($m){return '<'.$m[0].'>';}
 function give($w){return match($w){'cmp'=>$this->cmp(...),'flt'=>$this->flt(...),'scmp'=>self::scmp(...),'nope'=>$this->nope(...),'snope'=>static::snope(...),'pm'=>$this->pm(...)};}
 static function sgive($w){return match($w){'scmp'=>self::scmp(...),'snope'=>static::snope(...),'snope2'=>self::snope(...)};}
}
$s=new S;
t(fn()=>$s->go());
t(function()use($s){$a=[3,1,2];usort($a,$s->give('cmp'));return [$a,$s->log];});
t(function()use($s){$a=[3,1,2];usort($a,$s->give('scmp'));return $a;});
t(function()use($s){$a=[3,1,2];usort($a,S::sgive('scmp'));return $a;});
t(fn()=>array_filter([1,2,3],$s->give('flt')));
t(fn()=>array_map($s->give('nope'),[1,2],[3,4]));
t(fn()=>array_map($s->give('snope'),[1,2]));
t(fn()=>array_map(S::sgive('snope'),[1,2]));
t(fn()=>array_map(S::sgive('snope2'),[1,2]));
t(fn()=>preg_replace_callback('/\d/',$s->give('pm'),'a1b2'));
t(fn()=>nm($s->give('nope')));
t(fn()=>nm($s->give('snope')));
t(fn()=>nm(S::sgive('snope')));
t(fn()=>nm(S::sgive('snope2')));
t(fn()=>($s->give('nope'))(...['a'=>1,'b'=>2]));
t(fn()=>($s->give('snope'))(...['a'=>1,'b'=>2]));
t(fn()=>(S::sgive('snope'))(...['a'=>1]));
t(fn()=>call_user_func_array($s->give('nope'),['a'=>1,2]));
t(fn()=>call_user_func_array(S::sgive('snope'),[1,'k'=>2]));
t(fn()=>(Closure::fromCallable([$s,'zz']))(...['a'=>1]));
t(fn()=>(Closure::fromCallable('S::zz'))(...['a'=>1]));
t(fn()=>(Closure::fromCallable('S::zz'))(1,2));
t(fn()=>(Closure::fromCallable([$s,'zz']))(1,2));
t(fn()=>nm(Closure::fromCallable([$s,'zz'])));
t(fn()=>nm(Closure::fromCallable('S::zz')));
t(fn()=>nm(Closure::fromCallable(['S','zz'])));
t(fn()=>nm($s->zz(...)));
t(fn()=>nm(S::zz(...)));
t(fn()=>(S::zz(...))(...['q'=>1]));
t(fn()=>($s->zz(...))(...['q'=>1]));
t(function()use($s){ set_error_handler($s->eh(...)); $r=@trigger_error('boo'); restore_error_handler(); return $r;});
t(function()use($s){ $h=set_exception_handler($s->give('nope')); restore_exception_handler(); return $h;});
t(function()use($s){ spl_autoload_register($c=$s->give('nope')); $r=class_exists('NoSuchClassX'); spl_autoload_unregister($c); return $r;});
t(function()use($s){ $g=(function()use($s){yield from array_map($s->give('nope'),[1]);})(); return iterator_to_array($g,false);});
register_shutdown_function($s->give('nope'),1,2);
register_shutdown_function(S::sgive('scmp'),1,2);
register_shutdown_function(function()use($s){echo "shutdown ",x(($s->give('pm'))(['z'])),"\n";});
