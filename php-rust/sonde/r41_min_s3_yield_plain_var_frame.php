<?php
set_error_handler(function($n,$s,$f,$l){ $bt=debug_backtrace(); echo "[", $s, "@", $l, "/", $bt[1]['function'] ?? '-', "]"; return true; });
function g1(){ try { yield $u; } finally { echo '[fin]'; } }
function g2(){ try { yield $u; } catch(ErrorException $e){ echo 'c'; } }
function g3(){ yield $u; }
function g4(){ try { yield 'k' => $u; } finally { echo '[fin]'; } }
function g5(){ try { $x = yield $u; return $x; } finally { echo '[fin]'; } }
function g6(){ try { try { yield $u; } finally { echo '[fi]'; } } catch(ErrorException $e){ echo 'c'; } }
function g7(){ try { yield $u; } catch(ErrorException $e){ echo 'c'; } finally { echo '[fin]'; } }
function g8(){ $n='u'; try { yield from [$$n]; } finally { echo '[fin]'; } }
function g9(){ try { return yield $u; } finally { echo '[fin]'; } }
function d1($g){ foreach($g as $k=>$v){ echo json_encode([$k,$v]); } }
function d2($g){ try { foreach($g as $k=>$v){ echo json_encode([$k,$v]); } } catch(Throwable $e){ echo 'X'; } }
function d3($g){ $out=[]; try { foreach($g as $k=>$v){ $out[]=[$k,$v]; } $out[]=$g->getReturn(); } catch(Throwable $e){ echo 'X'; } echo json_encode($out); }
function d4($g){ $out=[]; foreach($g as $k=>$v){ $out[]=[$k,$v]; } echo json_encode($out); }
function d5($g){ echo json_encode(iterator_to_array($g, false)); }
function d6($g){ $v=$g->current(); echo json_encode($v); $g->next(); }
$i=0;
foreach(['d1','d2','d3','d4','d5','d6'] as $d) foreach(['g1','g2','g3','g4','g5','g6','g7','g8','g9'] as $f){ echo '#',++$i," $d $f "; $d($f()); echo "\n"; }
