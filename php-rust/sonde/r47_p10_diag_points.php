<?php
function t($n,$f){ echo "#$n "; try { $r=$f(); echo is_scalar($r)||$r===null?var_export($r,true):json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo "\n"; }

set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s@$l]"; return true; });
function w(){ return $u; } function wt(){ try { return $u; } finally { echo 'F'; } } function ty(int $a){ try { return $a; } finally {} }
function gy(){ try { yield $u; yield $k => $w; } finally { echo 'gf'; } } function rr(){ try { $x = $u . 'a'; return $x; } catch(Exception $e){ return 'c'; } }
#[\Deprecated] function dp($a){ try { return $a; } finally {} }
t(1,fn()=>w());
t(2,fn()=>wt());
t(3,fn()=>ty('5'));
t(4,fn()=>ty(5.0));
t(5,fn()=>iterator_to_array(gy()));
t(6,fn()=>rr());
t(7,fn()=>dp($zz));
t(8,fn()=>dp($zz . ty('7')));
t(9,fn()=>[$q1, ty('1'), $q2]);
t(10,fn()=>"a$q1" . wt());
t(11,function(){ $a=[]; return $a['k'] . wt(); });
t(12,function(){ return @$nope . wt(); });
t(13,function(){ set_error_handler(function($no,$s){ throw new ErrorException($s); }); try { return wt(); } catch(ErrorException $e){ return 'caught:'.$e->getMessage(); } finally { restore_error_handler(); } });
t(14,function(){ set_error_handler(function($no,$s){ throw new ErrorException($s); }); try { foreach(gy() as $k=>$v){ echo 'it'; } return 'n'; } catch(ErrorException $e){ return 'caught:'.$e->getMessage(); } finally { restore_error_handler(); } });
t(15,function(){ set_error_handler(function($no,$s){ throw new ErrorException($s); }); try { return ty($u1); } catch(Throwable $e){ return get_class($e).':'.$e->getMessage(); } finally { restore_error_handler(); } });
t(16,function(){ set_error_handler(function($no,$s){ echo "<$s>"; return false; }); try { return wt(); } finally { restore_error_handler(); } });
t(17,function(){ $f=function(){ try { return $nn; } finally { echo 'f'; } }; return [$f(), $f()]; });
t(18,function(){ $f=function(){ foreach([1,2] as $v){ try { if($v==1) continue; return $un; } finally { echo 'f'; } } }; return $f(); });
t(19,function(){ $g=(function(){ try { $x = yield $un; echo "x=$x"; return $un2; } finally { echo 'f'; } })(); $g->current(); $g->send(5); return $g->getReturn(); });
t(20,function(){ $o=new class { function __get($n){ try { return $this->$u; } catch(Error $e){ return 'E'; } } }; return $o->p; });
t(21,function(){ try { return intdiv(1, (int)$u0); } catch(DivisionByZeroError $e){ return 'dz'; } });
t(22,function(){ return (static function(){ try { return $q; } finally {} })->bindTo(new stdClass); });
t(23,function(){ $r=''; foreach([1,2] as $i){ try { $r.=$und; } finally { $r.='f'; } } return $r; });
echo "#24 end\n";
