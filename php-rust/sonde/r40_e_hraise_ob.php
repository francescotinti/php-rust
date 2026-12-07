<?php
class L { static $log=[]; static $act=[]; static $n=0; }
#[\Deprecated("dm")] function dz(){ return 1; }
function h($n,$s,$f,$l){ L::$log[]=$n.':'.substr($s,0,24); L::$n++; if(L::$n>6) { L::$log[]='STOP'; return true; }
 foreach(L::$act as $a){ switch($a){ case 'ar': $z="3 x"+1; break; case 'uv': $z=$nov; break; case 'ui': $q=[]; $z=$q['nk']; break; case 'dep': $z=dz(); break; case 'a2s': $z="".[1]; break;
  case 'th': throw new ErrorException($s,0,$n,$f,$l); case 'f': return false; case 'tr': trigger_error("T", E_USER_NOTICE); break;
  case 'set': set_error_handler(function($n,$s){ echo "[in:$s]"; return true; }); $z="2 q"+1; restore_error_handler(); break; case 'egl': L::$log[]='egl='.json_encode(error_get_last()['message']??null); break; } } return true; }
function t($l,$act,$f){ L::$log=[]; L::$n=0; L::$act=$act; echo "#$l "; try{$r=json_encode($f());}catch(\Throwable $e){$r=get_class($e).': '.substr($e->getMessage(),0,40);} L::$act=[]; echo $r,' | ',implode(';',L::$log),"\n"; }
function w(){ return "5 apples"+1; }
function e1(){ try { $x=$u; return w(); } catch(ErrorException $e){ return 'c'; } }
function c1(int $a){ try { return $a; } catch(ErrorException $e){ return 'c'; } }
#[\Deprecated("m1")] function d1($a=0){ return 'd1'; }
set_error_handler('h');
t(1, ["ar"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(2, ["uv"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(3, ["ui"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(4, ["dep"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(5, ["a2s"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(6, ["ar","uv"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(7, ["uv","ar"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(8, ["ar","f"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(9, ["uv","f"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(10, ["ar","th"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(11, ["uv","th"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(12, ["set"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(13, ["ar","ar"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(14, ["tr"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(15, ["egl"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
t(16, ["ui","dep","th"], function(){ ob_start(); $x=$u; echo "in"; $y="4 b"+1; return ob_get_clean(); });
