<?php
function t($l,$f){ echo "#$l "; try { $r=$f(); echo json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function g(){ yield 1; yield 2; yield 3; }
function e(){ return; yield; }
function one(){ yield 1; }
t(1, function(){ $g=g(); $o=[]; foreach ($g as $v) { $o[]=$v; } foreach ($g as $v) { $o[]='again'; } return $o; });
t(2, function(){ $g=g(); $g->current(); $o=[]; foreach ($g as $v) { $o[]=$v; } return $o; });
t(3, function(){ $g=g(); $g->next(); $o=[]; foreach ($g as $v) { $o[]=$v; } return $o; });
t(4, function(){ $g=g(); foreach ($g as $v) { break; } $o=[]; foreach ($g as $v) { $o[]=$v; } return $o; });
t(5, function(){ $g=g(); foreach ($g as $v) { if ($v==2) break; } $o=[]; foreach ($g as $v) { $o[]=$v; } return $o; });
t(6, function(){ $g=e(); $o=[]; foreach ($g as $v) { $o[]=$v; } foreach ($g as $v) { $o[]=$v; } return $o; });
t(7, function(){ $g=one(); foreach ($g as $v) {} $g->rewind(); return 'ok'; });
t(8, function(){ $g=one(); foreach ($g as $v) {} return iterator_to_array($g); });
t(9, function(){ $g=g(); $g->send('x'); return iterator_to_array($g); });
t(10, function(){ $g=g(); $g->current(); $g->rewind(); $g->next(); $g->rewind(); return 1; });
t(11, function(){ $g=g(); $g->next(); return [...$g]; });
t(12, function(){ $g=g(); $g->next(); function d(){ yield from func_get_args()[0]; } return iterator_to_array((function() use ($g){ yield from $g; })(), false); });
t(13, function(){ $g=one(); $g->next(); return [$g->valid(), iterator_to_array($g)]; });
t(14, function(){ $g=g(); $g->next(); return array_map(fn($x)=>$x, iterator_to_array($g)); });
t(15, function(){ $g=one(); $g->next(); foreach ($g as $v) {} return 1; });
t(16, function(){ $g=g(); $g->next(); $i = new IteratorIterator($g); $i->rewind(); return 1; });
function k1(){ try { yield $k => f1(); } catch (ErrorException $e) { return 'c'; } }
function f1(){ echo "[f1]"; return 1; }
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s,0,$n,$f,$l); });
function k2(){ try { yield $k => $v; } catch (ErrorException $e) { return 'c'; } }
function k3(){ try { yield $k => 1; } catch (ErrorException $e) { return 'c'; } }
function k4(){ try { yield $k => $v . 'x'; } catch (ErrorException $e) { return 'c'; } }
foreach (['k1','k2','k3','k4'] as $fn) t($fn, function() use ($fn){ $g=$fn(); $o=[]; foreach ($g as $kk=>$vv) { $o[]=[$kk,$vv]; } $o[]=$g->getReturn(); return $o; });
