<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class P { 
  function im($a,$b=2,...$r){ return "$a$b".count($r).static::class; }
  static function sm($a,$b){ return "$a$b".static::class; }
  function gen($a,$b){ yield "$a$b".static::class; }
  function __call($n,$a){ return "call:$n:".json_encode($a); }
  function h($w){ $x=['b'=>1]; $y=['a'=>1,'b'=>2]; return match($w){
    1=>P::im(...$x), 2=>P::im(...$y), 3=>P::sm(...$x), 4=>P::sm(...$y), 5=>iterator_to_array(P::gen(...$x)), 6=>iterator_to_array(P::gen(...$y)), 7=>iterator_to_array(P::gen(1)),
    8=>P::im(b: 3), 9=>P::im(b:3, a:1), 10=>P::sm(b: 3), 11=>P::zz(...$x), 12=>P::zz(q: 1),
    13=>[$this,'im'](...)(...$x), 14=>[$this,'im'](...)(...$y), 15=>['P','sm'](...)(...$x), 16=>['P','sm'](...)(...$y), 17=>'P::sm'(...)(...$y),
    18=>[$this,'gen'](...)(...$x)->current(), 19=>[$this,'gen'](...)(...$y)->current(), 20=>[$this,'zz'](...)(...$y),
    21=>call_user_func_array(P::im(...), $x), 22=>call_user_func_array(P::im(...), $y), 23=>call_user_func_array([$this,'im'](...), $y), 24=>call_user_func_array('P::im', $y),
    25=>call_user_func_array([P::class,'im'], $y), 26=>call_user_func_array(['P','sm'](...), $x), 27=>call_user_func_array(static fn($a,$b)=>"$a$b".static::class, $y),
    28=>call_user_func_array(static fn($a,$b)=>"$a$b", $x), 29=>P::im(...[1,2,3,4]), 30=>P::im(...[1], ...['z'=>5]),
    31=>func_tr(fn()=>P::im(...$x)), 32=>func_tr(fn()=>[$this,'im'](...)(...$x)), 33=>func_tr(fn()=>call_user_func_array(static fn($a,$b)=>1, $x)), 34=>func_tr(fn()=>P::sm(1)), 35=>func_tr(fn()=>iterator_to_array(P::gen(1))),
  }; }
}
function func_tr($f){ try { $f(); return 'no'; } catch(Error $e){ $o=[]; foreach($e->getTrace() as $fr) $o[]=($fr['class']??'').($fr['type']??'').$fr['function']; return $e->getLine().':'.implode('<',array_slice($o,0,3)); } }
class K extends P {}
foreach([new P,new K] as $o) for($i=1;$i<=35;$i++){ t(get_class($o).$i, fn()=>$o->h($i)); }
