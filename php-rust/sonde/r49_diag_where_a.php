<?php
set_error_handler(function($no,$msg,$file,$line){ throw new ErrorException($msg, 0, $no, $file, $line); });
$log = [];
function side($s){ global $log; $log[] = $s; return $s; }
function t($n,$f){ global $log; $log=[]; echo "#$n "; try { $r=$f(); echo '=',json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(),'@',$e->getLine(),' tr=',count($e->getTrace()),':',$e->getTrace()[0]['function']??'-'; } echo ' log=',implode(',',$log),"|\n"; }
function a1(){ $a=[1];
  $x = "$a";
  side('after');
  return 1;
}
function a2(){ $a=[1];
  $x = "$a"; $y = side('s');
  return $y;
}
function a3(){
  $x = "5 apples" + 1;
  $GLOBALS['log'][] = 'g';
  return $x;
}
function a4(){ $a=[1];
  return side("$a");
}
function a5(){ $a=[1];
  $o = new stdClass;
  $o->p = "$a";
  $o->q = 2;
  return $o->q;
}
function a6(){ $a=[1];
  for ($i=0; $i<3; $i++) {
    $x = "$a";
    side("i$i");
  }
  return 1;
}
function a7(){ $a=[1];
  if ("$a" === 'Array') {
    side('then');
  }
  return 1;
}
function a8(){ $a = [];
  $v = $a['nokey'];
  side('after');
  return $v;
}
function a9(){
  $v = 1 + "3 x";
  try { side('in-try'); } catch (ErrorException $e) { side('caught-inner'); }
  return $v;
}
function a10(){ $a=[1];
  try { $x = "$a"; side('after'); } catch (ErrorException $e) { side('caught'); }
  return 1;
}
class C { function m(){ $a=[1]; $x = "$a"; side('m-after'); return 1; } }
t(1,'a1'); t(2,'a2'); t(3,'a3'); t(4,'a4'); t(5,'a5'); t(6,'a6'); t(7,'a7'); t(8,'a8'); t(9,'a9'); t(10,'a10');
t(11,function(){ return (new C)->m(); });
t(12,function(){ $a=[1]; $s = "$a"; side('closure-after'); return 1; });
