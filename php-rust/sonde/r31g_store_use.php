<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class S { public $log=[]; private function onErr($n,$s){ $this->log[]="err:$s"; return true; } private static function auto($c){ echo "[auto:$c]"; } private function fin($x='f'){ echo "[shut:$x]"; }
  function reg(){ set_error_handler($this->onErr(...)); spl_autoload_register(self::auto(...)); register_shutdown_function($this->fin(...), 'a'); register_shutdown_function(static::sfin(...)); return $this; }
  private static function sfin(){ echo "[sshut]"; }
  function exc(){ set_exception_handler(self::onExc(...)); } private function onExc($e){ echo "[exc:",$e->getMessage(),"]"; }
  function cmp(){ return [$this->fin(...) == $this->fin(...), $this->fin(...) === $this->fin(...), self::auto(...) == self::auto(...)]; }
  function tick(){ $f=$this->fin(...); $g=clone $f; ob_start(); $g('c'); return ob_get_clean(); }
  function it(){ return iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1,2,3,4]), self::even(...)), false); } private static function even($v){ return $v%2==0; }
  function srt(){ $a=[3,1,2]; uasort($a, $this->c(...)); return array_values($a); } private function c($a,$b){ return $a<=>$b; }
  function ob(){ ob_start(self::up(...)); echo 'abc'; ob_end_flush(); return 1; } private static function up($b){ return strtoupper($b); }
  function wk(){ $a=['a'=>['b'=>1]]; array_walk_recursive($a, $this->w(...)); return $this->log; } private function w($v,$k){ $this->log[]="$k=$v"; }
  function ser(){ return serialize($this->fin(...)); }
  function vex(){ return is_callable($this->fin(...), false, $n) ? $n : 'no'; }
  function cn(){ is_callable(self::auto(...), false, $n); return $n; }
  function spl(){ return count(spl_autoload_functions()); }
}
$s = (new S)->reg();
t(1, function() use($s){ echo $undef; return $s->log; });
t(2, fn()=>class_exists('NopeClass'));
t(3, fn()=>$s->cmp());
t(4, fn()=>$s->tick());
t(5, fn()=>$s->it());
t(6, fn()=>$s->srt());
t(7, fn()=>$s->ob());
t(8, fn()=>$s->wk());
t(9, fn()=>$s->ser());
t(10, fn()=>$s->vex());
t(11, fn()=>$s->cn());
t(12, fn()=>$s->spl());
t(13, function() use($s){ $f=$s->reg(...); return (new ReflectionFunction($f))->getName(); });
t(14, function() use($s){ $f=Closure::fromCallable([$s,'srt']); $g=Closure::fromCallable($f); return [$f===$g, $g()]; });
t(15, function() use($s){ $f=$s->srt(...); $g=$f(...); return [$f===$g, $g->call(new S)]; });
t(16, function() use($s){ $f=$s->srt(...); return $f->__invoke(); });
t(17, function() use($s){ $f=S::class; $g=[$s,'srt']; return [is_callable($g), $g(...)()]; });
t(18, function() use($s){ $f=$s->srt(...); return array_map($f->__invoke(...), [1]); });
t(19, function() use($s){ $f=$s->srt(...); $h=$f->bindTo(new S); return $h(); });
t(20, function() use($s){ $f=$s->srt(...); $h=@$f->bindTo(new stdClass); return $h; });
t(21, function() use($s){ $f=$s->srt(...); $h=@$f->bindTo(null); return $h; });
t(22, function() use($s){ $f=$s->srt(...); $h=@Closure::bind($f, new S, 'stdClass'); return $h; });
t(23, function() use($s){ $f=$s->srt(...); $c=$f->call(...); return $c(new S); });
t(24, function() use($s){ $w=WeakReference::create($s->srt(...)); return $w->get()===null; });
$s->exc();
throw new Exception('boom');
