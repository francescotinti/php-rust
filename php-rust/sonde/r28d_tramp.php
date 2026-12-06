<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class G { private function j(&$q,$r=1){$q='set';return 'G::j';} private static function s(&$q=1){$q='set';return 'G::s';}
  function __call($n,$a){return ['__call',bin2hex($n),$a,func_get_args()===[$n,$a]];}
  static function __callStatic($n,$a){return ['__callStatic',bin2hex($n),$a];}
  function bt($x=1){ return array_map(fn($f)=>($f['class']??'').($f['type']??'').bin2hex($f['function']).':'.json_encode($f['args']??null), debug_backtrace()); }
  function thr(){ throw new Exception('x'); }
  static function in(){ return [static::zz(...), self::zz(...), G::zz(...)]; } }
class T { function __call($n,$a){ return array_map(fn($f)=>($f['class']??'').($f['type']??'').bin2hex($f['function']), debug_backtrace()); }
  static function __callStatic($n,$a){ return array_map(fn($f)=>($f['class']??'').($f['type']??'').bin2hex($f['function']), debug_backtrace()); } 
  private function h(){} private static function hs(){} }
class X { function __call($n,$a){ throw new Exception("call ".bin2hex($n)); } static function __callStatic($n,$a){ throw new Exception("cs ".bin2hex($n)); } private function h(){} private static function hs(){} }
$g=new G; $t=new T; $x=new X;
t('user fromCallable 2 args', fn()=>Closure::fromCallable('strlen', true)('abc'));
t('user fromCallable 2 args false', fn()=>Closure::fromCallable('strlen', false)('abc'));
t('user fromCallable 2 args meth', fn()=>Closure::fromCallable([$g,'j'], true)(...['q'=>1]));
t('user fromCallable 3 args', fn()=>Closure::fromCallable('strlen', true, 3)('abc'));
t('user fromCallable 0 args', fn()=>Closure::fromCallable());
t('user fromCallable named', fn()=>Closure::fromCallable(callback:'strlen')('abc'));
t('user fromCallable named bad', fn()=>Closure::fromCallable(callback:'strlen', x:true)('abc'));
t('user fromCallable 3-arr', fn()=>Closure::fromCallable(['G','s',"\0G"]));
t('user fromCallable 3-arr b', fn()=>Closure::fromCallable(['G','in','G'])());
t('user call 3-arr', fn()=>call_user_func(['G','in',"\0G"]));
t('is_callable 3-arr', fn()=>is_callable(['G','in',"\0G"]));
t('user dyn 3-arr', function(){ $c=['G','in',"\0G"]; return count($c()); });
t('fcc 3-arr', function(){ $c=['G','in',"\0G"]; return $c(...); });
t('fcc 4-arr', function(){ $c=['G','in',"\0G",1]; return $c(...); });
t('byref fc inst', function() use($g){ $v=0; $f=Closure::fromCallable([$g,'j']); $r=$f($v); return [$r,$v]; });
t('byref fcc inst', function() use($g){ $v=0; $f=$g->j(...); $r=$f($v); return [$r,$v]; });
t('byref fcc static', function(){ $v=0; $f=G::s(...); $r=$f($v); return [$r,$v]; });
t('mix spread fcc', fn()=>($g->j(...))(...[1,2],...['a'=>3,'b'=>4]));
t('mix spread fcc static', fn()=>(G::s(...))(...[1,2],...['a'=>3,'b'=>4]));
t('mix spread fc', fn()=>(Closure::fromCallable([$g,'j']))(...[1,2],...['a'=>3]));
t('spread name then pos fcc', fn()=>($g->j(...))(...['a'=>3],...[4]));
t('spread name then pos same', fn()=>($g->j(...))(...['a'=>3,4]));
t('spread dup', fn()=>($g->j(...))(...['a'=>3],...['a'=>4]));
t('numeric-string', fn()=>($g->j(...))(...['5'=>3,'a'=>4]));
t('extra pos', fn()=>($g->j(...))(1,2,3,4,5));
t('cufa fcc names', fn()=>call_user_func_array($g->j(...),['a'=>1,'b'=>2]));
t('cufa fc names', fn()=>call_user_func_array(Closure::fromCallable([$g,'j']),['a'=>1]));
t('cufa fc static names', fn()=>call_user_func_array(Closure::fromCallable('G::s'),['a'=>1]));
t('cufa fc missing names', fn()=>call_user_func_array(Closure::fromCallable([$g,'nope']),['a'=>1]));
t('cufa fc mixed', fn()=>call_user_func_array(Closure::fromCallable([$g,'nope']),[1,'a'=>1]));
t('fc invoke names', fn()=>Closure::fromCallable([$g,'nope'])->__invoke(...['a'=>1]));
t('fcc invoke names', fn()=>($g->nope(...))->__invoke(...['a'=>1]));
t('bt fcc inst', fn()=>($t->h(...))(1));
t('bt fcc static', fn()=>(T::hs(...))(1));
t('bt fc inst', fn()=>(Closure::fromCallable([$t,'h']))(1));
t('bt fc static', fn()=>(Closure::fromCallable('T::hs'))(1));
t('bt fcc named', fn()=>($t->h(...))(...['a'=>1]));
t('bt array_map', fn()=>array_map($t->h(...),[1]));
t('thr fcc', fn()=>($x->h(...))());
t('thr fcc s', fn()=>(X::hs(...))());
t('thr fc', fn()=>(Closure::fromCallable([$x,'h']))());
t('thr fc s', fn()=>(Closure::fromCallable('X::hs'))());
t('trace fcc', function() use($x){ try{ ($x->h(...))(1); }catch(Exception $e){ return array_map(fn($f)=>($f['class']??'').($f['type']??'').bin2hex($f['function']).json_encode($f['args']??null),$e->getTrace()); } });
t('trace fc', function() use($x){ try{ (Closure::fromCallable([$x,'h']))(1); }catch(Exception $e){ return preg_replace('/\(\d+\)/','(N)',preg_replace('~/[^ ]*/~','',$e->getTraceAsString())); } });
t('trace fcc str', function() use($x){ try{ (X::hs(...))(1); }catch(Exception $e){ return bin2hex(preg_replace('/\(\d+\)/','(N)',preg_replace('~/[^ ]*/~','',$e->getTraceAsString()))); } });
t('real method bt', fn()=>($g->bt(...))(...['x'=>2]));
t('fc twice', fn()=>Closure::fromCallable(Closure::fromCallable([$g,'nope']))(...['a'=>1]));
t('fcc of fc', fn()=>(Closure::fromCallable([$g,'nope'])(...))(...['a'=>1]));
t('fc of fcc', fn()=>Closure::fromCallable($g->nope(...))(...['a'=>1]));
t('fcc of fcc', fn()=>(($g->nope(...))(...))(...['a'=>1]));
t('fcc invoke fcc', fn()=>(($g->nope(...))->__invoke(...))(...['a'=>1]));
t('bind tramp', fn()=>Closure::bind($g->nope(...), new G, G::class)(1));
t('call tramp', fn()=>($g->nope(...))->call(new G, 1));
