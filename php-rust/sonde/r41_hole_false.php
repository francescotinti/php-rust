<?php
class L { static $log=[]; static $mode='log'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l); }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function tg($l,$f){ t($l, function() use($f){ $g=$f(); $out=[]; try { foreach($g as $k=>$v){ $out[]=[$k,$v]; } $out[]=['R',$g->getReturn()]; } catch(\Throwable $e){ $out[]=['X',get_class($e),substr($e->getMessage(),0,30),$e->getLine(),$e->getTrace()[0]['function']??'-']; } return $out; }); }
function w(){ return "5 apples"+1; }
function id($x){ return $x; }
set_error_handler('h');
function m($mode,$l,$f){ L::$mode=$mode; t($l,$f); }
class Dz { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo "[D{$this->n}]"; } }
function tr(\Throwable $e){ return get_class($e).':'.$e->getMessage().'@'.$e->getLine().'|'.implode(',',array_map(fn($f)=>($f['class']??'').($f['function']).'('.count($f['args']??[]).')', array_slice($e->getTrace(),0,3))); }

function p3($a, $b, $c=3){ return func_get_args(); }
function pt(int $a, string $b, $c=3){ try { return [$a,$b,$c]; } catch(Exception $e){ return 0; } }
function pd($a, $b=[1,2], $c=PHP_INT_SIZE){ return [$a,$b,$c]; }
function pv($a, $b, ...$r){ return [$a,$b,$r]; }
function pr(&$a, $b, $c=1){ $a='w'; return $b; }
#[\Deprecated("x")] function pdep($a, $b, $c=1){ return 1; }
function gen3($a, $b, $c=3){ yield $a; yield $b; return $c; }
function gent(int $a, $b){ try { yield $a; } finally { echo '[gf]'; } }
class K { public $x; function __construct(public $a, public $b, public $c=3){ echo '[ctor]'; } function __destruct(){ echo '[kd]'; }
  function im($a,$b,$c=0){ return [$a,$b,$c]; } static function sm($a,$b,$c=0){ return [$a,$b,$c]; }
  function __call($n,$a){ return ['__call',$n,$a]; } static function __callStatic($n,$a){ return ['__cs',$n,$a]; }
  function gm($a,$b){ yield $a; } static function gs($a,$b){ yield $a; } }
abstract class AB { abstract function am($a,$b); static function mk(){ return new class extends AB { function am($a,$b,$c=1){ return [$a,$b,$c]; } }; } }
interface IF1 { static function is($a,$b); } class IM implements IF1 { static function is($a,$b,$c=2){ return [$a,$b]; } }
m('false', 1, function(){ $a=[]; try { $r = p3(c: 1, a: 2); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 2, function(){ $a=[]; try { $r = p3(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 3, function(){ $a=[]; try { $r = p3(1, c: 5); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 4, function(){ $a=[]; try { $r = pt(b: 'x', a: 1.0); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 5, function(){ $a=[]; try { $r = pt(c: 1, b: 2); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 6, function(){ $a=[]; try { $r = pt(c: $u, b: $u2); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 7, function(){ $a=[]; try { $r = pt(a: "5 a", c: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 8, function(){ $a=[]; try { $r = pd(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 9, function(){ $a=[]; try { $r = pd(c: $u); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 10, function(){ $a=[]; try { $r = pv(b: 1, z: 2); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 11, function(){ $a=[]; try { $r = pv(1, z: 2); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 12, function(){ $a=[]; try { $r = pr(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 13, function(){ $a=[]; try { $r = pr(c: 2, b: 3); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 14, function(){ $a=[]; try { $r = pdep(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 15, function(){ $a=[]; try { $r = pdep(c: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 16, function(){ $a=[]; try { $r = pdep(1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 17, function(){ $a=[]; try { $r = iterator_to_array(gen3(b: 1)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 18, function(){ $a=[]; try { $r = iterator_to_array(gen3(1)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 19, function(){ $a=[]; try { $r = gen3(c: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 20, function(){ $a=[]; try { $r = iterator_to_array(gent(b: 1)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 21, function(){ $a=[]; try { $r = iterator_to_array(gent(1)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 22, function(){ $a=[]; try { $r = iterator_to_array(gent("5 a")); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 23, function(){ $a=[]; try { $r = gent(); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 24, function(){ $a=[]; try { $r = new K(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 25, function(){ $a=[]; try { $r = new K(1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 26, function(){ $a=[]; try { $r = new K(c: new Dz(1), b: new Dz(2)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 27, function(){ $a=[]; try { $r = (new K(1,2))->im(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 28, function(){ $a=[]; try { $r = K::sm(c: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 29, function(){ $a=[]; try { $r = K::sm(1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 30, function(){ $a=[]; try { $r = (new K(1,2))->nope(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 31, function(){ $a=[]; try { $r = K::nope(b: 1, a: 2); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 32, function(){ $a=[]; try { $r = iterator_to_array((new K(1,2))->gm(b: 1)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 33, function(){ $a=[]; try { $r = iterator_to_array(K::gs(1)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 34, function(){ $a=[]; try { $r = AB::mk()->am(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 35, function(){ $a=[]; try { $r = AB::mk()->am(1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 36, function(){ $a=[]; try { $r = IM::is(b: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 37, function(){ $a=[]; try { $r = IM::is(c: 1, a: 2); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 38, function(){ $a=[]; try { $r = call_user_func_array('p3', ['c'=>1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 39, function(){ $a=[]; try { $r = call_user_func_array('gen3', ['b'=>1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 40, function(){ $a=[]; try { $r = call_user_func_array([new K(1,2),'im'], ['b'=>1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 41, function(){ $a=[]; try { $r = call_user_func_array('pt', ['b'=>1,'c'=>$u]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 42, function(){ $a=[]; try { $r = array_map('gen3', [1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 43, function(){ $a=[]; try { $r = array_map(fn($x)=>iterator_to_array(gen3($x)), [1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 44, function(){ $a=[]; try { $r = (function($a,$b){ yield 1; })(1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 45, function(){ $a=[]; try { $r = (static fn($a,$b)=>1)(...['b'=>1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 46, function(){ $a=[]; try { $r = (p3(...))(...['c'=>1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 47, function(){ $a=[]; try { $r = (gen3(...))(...['b'=>1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 48, function(){ $a=[]; try { $r = (K::sm(...))(...['c'=>1]); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 49, function(){ $a=[]; try { $r = (function(){ foreach(gen3(1) as $v){} })(); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 50, function(){ $a=[]; try { $r = (function(){ yield from gen3(b: 2); })()->current(); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 51, function(){ $a=[]; try { $r = p3(new Dz(3), c: new Dz(4)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 52, function(){ $a=[]; try { $r = p3(c: new Dz(5), a: new Dz(6)); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 53, function(){ $a=[]; try { $r = (function(){ try { return p3(c: 1); } finally { echo '[fin]'; } })(); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 54, function(){ $a=[]; try { $r = (function(){ try { return gen3(1); } catch(ArgumentCountError $e){ return 'in:'.tr($e); } })(); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 55, function(){ $a=[]; try { $r = pt($u, c: 1); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
m('false', 56, function(){ $a=[]; try { $r = p3(a: $u, c: $a['k'] ?? $v); return is_object($r) ? get_class($r) : $r; } catch(Error $e){ return tr($e); } });
