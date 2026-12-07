<?php
class L { static $log=[]; static $mode='none'; static $n=0; }
function h($n,$s,$f,$l){ $bt=debug_backtrace(); $tag=$n.':'.substr($s,0,30).'@'.$l.'/'.($bt[1]['function']??'-'); L::$n++;
 switch(L::$mode){ case 'echo': echo "[$tag]"; return true; case 'false': L::$log[]=$tag; return false; case 'throw': throw new ErrorException($s,0,$n,$f,$l);
 case 'throw2': if(L::$n==2) throw new ErrorException($s,0,$n,$f,$l); L::$log[]=$tag; return true;
 case 'raise': L::$log[]=$tag; if(L::$n==1){ $z = "3 x" + 1; } return true; }
 L::$log[]=$tag; return true; }
function t($l,$f){ L::$log=[]; L::$n=0; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40).' @'.$e->getLine().' '.($e->getTrace()[0]['function']??'-');} echo $r,' | ',implode(';',L::$log),"\n"; }
function w(){ return "5 apples"+1; }

class D { function __destruct(){ echo 'D'; } }
function &rr1(){ static $s=1; try { $x=$u; return $s; } finally { $s++; } }
function rr2(){ try { return $u; } finally { return 'fin'; } }
function rr3(){ try { try { return w(); } finally { $y=$u; } } catch(ErrorException $e){ return 'o:'.substr($e->getMessage(),0,9); } }
function rr4(){ foreach([1,2,3] as $i){ try { if($i==2) return $u.$i; } catch(ErrorException $e){ return 'c'.$i; } finally { echo "f$i"; } } }
function rr5($k){ try { switch($k){ case 1: return $u; case 2: return w(); default: return match(true){ default => $u.'m' } ; } } catch(ErrorException $e){ return 'c'.$k; } }
function rr6(){ try { $r = yield $u; return $r . w(); } catch(ErrorException $e){ return 'c'; } }
function rr7(){ $x=$u; return 1; try {} catch(Exception $e){} }
function rr8(){ if(func_num_args()) return $u; try { return 't'; } catch(Exception $e){} }
function rr9(){ try { return $u; } catch(ErrorException $e){ try { return w(); } catch(ErrorException $e2){ return 'c2'; } finally { echo 'F2'; } } finally { echo 'F1'; } }
function rr10(){ $o=new D; try { return $u; } catch(ErrorException $e){ return 'c'; } }
function rr11(){ try { return rr2() . $u; } catch(ErrorException $e){ return 'c'; } }
function rr12(){ try { throw new LogicException('L'); } finally { return $u; } }
function rr13(){ try { return fn()=>$u; } catch(ErrorException $e){ return 'c'; } }
function g2(){ $x=$u; yield 1; return w(); }
function rr14(){ try { $r = yield from g2(); return $r; } catch(ErrorException $e){ return 'c'; } }
function rr15(){ try { return [$u, w(), $u2]; } catch(ErrorException $e){ return 'c:'.substr($e->getMessage(),0,12); } finally { echo 'F'; } }
function rr16(){ $i=0; while(true){ try { $i++; if($i>2) return $u.$i; continue; } catch(ErrorException $e){ return 'c'.$i; } finally { echo "f"; } } }
function rr17(){ try { return w() + w(); } catch(ErrorException $e){ return 'c'; } finally { $z = $u; } }
function rr18(){ try { try { return $u; } finally { echo 'i'; } } finally { echo 'o'; } }
function rr19(): int { try { return "7"; } finally { $q=$u; } }
function rr20(){ try { return $u ?? w(); } catch(ErrorException $e){ return 'c'; } }
function rr21(){ try { return; } finally { $q=w(); } }
function rr22(){ try { if(w()) return 'y'; return 'n'; } catch(ErrorException $e){ return 'c'; } }
function rr23(){ try { return isset($u) ? 1 : $u; } catch(ErrorException $e){ return 'c'; } }
class R { public $p=3; function m(){ try { return $this->nop; } catch(ErrorException $e){ return 'c'; } } function __get($n){ return w(); } 
  static function s(){ try { return static::t(); } catch(ErrorException $e){ return 'cs'; } } static function t(){ return $u; } }

L::$mode='throw2'; set_error_handler('h');
t(1, function(){ $r=&rr1(); return $r; });
t(2, function(){ return rr2(); });
t(3, function(){ return rr3(); });
t(4, function(){ return rr4(); });
t(5, function(){ return rr5(1); });
t(6, function(){ return rr5(2); });
t(7, function(){ return rr5(3); });
t(8, function(){ $g=rr6(); $g->current(); $g->send("s"); return $g->getReturn(); });
t(9, function(){ return rr7(); });
t(10, function(){ return rr8(1); });
t(11, function(){ return rr8(); });
t(12, function(){ return rr9(); });
t(13, function(){ return rr10(); });
t(14, function(){ return rr11(); });
t(15, function(){ return rr12(); });
t(16, function(){ $f=rr13(); return $f(); });
t(17, function(){ $g=rr14(); foreach($g as $v){} return $g->getReturn(); });
t(18, function(){ return rr15(); });
t(19, function(){ return rr16(); });
t(20, function(){ return rr17(); });
t(21, function(){ return rr18(); });
t(22, function(){ return rr19(); });
t(23, function(){ return rr20(); });
t(24, function(){ return rr21(); });
t(25, function(){ return rr22(); });
t(26, function(){ return rr23(); });
t(27, function(){ return (new R)->m(); });
t(28, function(){ return R::s(); });
t(29, function(){ return rr2() . rr7() . rr18(); });
t(30, function(){ return [rr15(), $nope]; });
t(31, function(){ return $nope . rr15(); });
t(32, function(){ return rr8(rr8(1)); });
t(33, function(){ return array_map("rr8",[1]); });
t(34, function(){ return iterator_to_array(rr14()); });
t(35, function(){ return @rr15(); });
t(36, function(){ return rr17() + rr19(); });
