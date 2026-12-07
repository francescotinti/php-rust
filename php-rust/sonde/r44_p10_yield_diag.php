<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_string($r)?$r:json_encode($r); } catch(Throwable $x){ echo get_class($x),':',$x->getMessage(),'@',$x->getLine(); } echo "\n"; }

function eh(){ set_error_handler(function($n,$s,$f,$l){ echo "[",$s,"@",$l-$GLOBALS['B'],"]"; return true; }); }
function th(){ set_error_handler(function($n,$s){ throw new ErrorException($s); }); }
$B=__LINE__;
function y1(){ try { yield $u; echo 'a'; yield 2; } finally { echo 'F'; } }
function y2(){ foreach([1,2] as $v){ try { yield $u; continue; } finally { echo 'F'; } } }
function y3(){ foreach([1,2] as $v){ try { yield $k => $u; } catch(ErrorException $e){ echo 'C'; } finally { echo 'F'; } } }
function y4(){ try { $x = yield $u; echo "x=$x"; return $w; } finally { echo 'F'; } }
function y5(){ try { yield from y1(); } finally { echo 'G'; } }
function y6(){ foreach(new ArrayIterator([1,2]) as $v){ try { yield $u; } finally { echo 'F'; } break; } echo 'after'; }
function y7(){ try { try { yield $u; } finally { echo 'F'; yield $w; echo 'G'; } } catch(ErrorException $e){ echo 'C'; } }
function &y8(){ $a=1; try { yield $a; yield $u; } finally { echo 'F'; } }
function run($g){ $o=''; try { foreach($g as $k=>$v){ $o.=var_export($v,true).','; } } catch(ErrorException $e){ $o.='E:'.$e->getMessage(); } return $o.($g->valid()?'V':'D'); }
t(1,function(){ eh(); try { return run(y1()); } finally { restore_error_handler(); } });
t(2,function(){ th(); try { return run(y1()); } finally { restore_error_handler(); } });
t(3,function(){ eh(); try { return run(y2()); } finally { restore_error_handler(); } });
t(4,function(){ th(); try { return run(y2()); } finally { restore_error_handler(); } });
t(5,function(){ eh(); try { return run(y3()); } finally { restore_error_handler(); } });
t(6,function(){ th(); try { return run(y3()); } finally { restore_error_handler(); } });
t(7,function(){ eh(); try { $g=y4(); $g->current(); $g->send('S'); return var_export($g->getReturn(),true); } finally { restore_error_handler(); } });
t(8,function(){ eh(); try { return run(y5()); } finally { restore_error_handler(); } });
t(9,function(){ th(); try { return run(y5()); } finally { restore_error_handler(); } });
t(10,function(){ eh(); try { return run(y6()); } finally { restore_error_handler(); } });
t(11,function(){ eh(); try { return run(y7()); } finally { restore_error_handler(); } });
t(12,function(){ eh(); try { return run(y8()); } finally { restore_error_handler(); } });
t(13,function(){ th(); try { $g=y1(); try { $g->current(); } catch(ErrorException $e){ echo 'E1'; } try { $g->next(); } catch(Throwable $e){ echo 'E2'; } return $g->valid()?'V':'D'; } finally { restore_error_handler(); } });
t(14,function(){ th(); try { $o=''; foreach([1,2] as $i){ try { foreach(y2() as $v){ $o.='v'; } } catch(ErrorException $e){ $o.='E'; continue; } finally { $o.='f'; } } return $o; } finally { restore_error_handler(); } });
t(15,function(){ th(); try { $o=''; foreach([1,2] as $i){ foreach([3,4] as $j){ try { foreach(y1() as $v){ $o.='v'; } } catch(ErrorException $e){ $o.='E'; continue 2; } finally { $o.='f'; } } } return $o; } finally { restore_error_handler(); } });
t(16,function(){ eh(); try { $f=function(){ try { return $u; } finally { echo 'F'; } }; $o=''; foreach([1,2] as $i){ $o.=var_export($f(),true); } return $o; } finally { restore_error_handler(); } });
t(17,function(){ th(); try { $f=function(){ foreach([1,2] as $v){ try { return $u; } catch(ErrorException $e){ echo 'C'; } } return 'end'; }; try { return $f(); } catch(ErrorException $e){ return 'out'; } } finally { restore_error_handler(); } });
t(18,function(){ th(); try { $f=function(){ foreach([1,2] as $v){ try { return $u[0]; } catch(ErrorException $e){ echo 'C'; continue; } finally { echo 'F'; } } return 'end'; }; try { return $f(); } catch(ErrorException $e){ return 'out'; } } finally { restore_error_handler(); } });
t(19,function(){ eh(); try { $f=function(){ foreach([1,2] as $v){ try { try { return $u; } finally { echo 'F'; } } finally { echo 'G'; } } }; return var_export($f(),true); } finally { restore_error_handler(); } });
t(20,function(){ th(); try { $o=''; foreach([1,2] as $i){ $f=function(){ foreach([1,2] as $v){ return $u; } }; try { $f(); } catch(ErrorException $e){ $o.='E'; } } return $o; } finally { restore_error_handler(); } });
t(21,function(){ th(); try { $o=''; foreach(new ArrayIterator([1,2,3]) as $i){ $g=(function(){ foreach([1,2] as $v){ yield $u; } })(); try { foreach($g as $x){ $o.='x'; } } catch(ErrorException $e){ $o.='E'; } } return $o; } finally { restore_error_handler(); } });
t(22,function(){ eh(); try { $g=(function(){ foreach([1,2] as $v){ foreach([3] as $w){ try { yield $u; continue 2; } finally { echo 'F'; } } } })(); return run($g); } finally { restore_error_handler(); } });
