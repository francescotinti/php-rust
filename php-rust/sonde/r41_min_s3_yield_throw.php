<?php
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s,0,$n,$f,$l); });
function g1(){ try { yield $u; echo 'after'; } finally { echo '[fin]'; } }
function g2(){ try { yield $u; echo 'after'; } catch(ErrorException $e){ echo '[c-in-gen]'; yield 'c'; } }
function g3(){ yield $u; echo 'after'; }
function g4(){ try { yield 'k' => $u; } catch(ErrorException $e){ echo '[c-in-gen]'; } finally { echo '[fin]'; } }
function g5(){ try { $x = yield $u; return $x; } catch(ErrorException $e){ echo '[c-in-gen]'; return 'cr'; } }
function g6(){ try { yield 1; return $u; } catch(ErrorException $e){ echo '[c-in-gen]'; return 'cr'; } }
function g7(){ try { yield 1; return $u; } finally { echo '[fin]'; } }
function g8(){ try { yield $u => 1; } catch(ErrorException $e){ echo '[c-in-gen]'; } }
function g9(){ try { return yield $u; } catch(ErrorException $e){ echo '[c-in-gen]'; } }
function g10(){ try { yield ($u); } catch(ErrorException $e){ echo '[c-in-gen]'; } }
function g11(){ try { yield (string)$u; } catch(ErrorException $e){ echo '[c-in-gen]'; } }
function g12(){ try { yield 1; yield $u; yield 3; } catch(ErrorException $e){ echo '[c-in-gen]'; yield 'c'; } }
function d1($g){ try { foreach($g as $k=>$v){ echo json_encode([$k,$v]); } echo ' R=',json_encode($g->getReturn()); } catch(Throwable $e){ echo ' X:',get_class($e),':',$e->getMessage(),'@',$e->getLine(),'/',$e->getTrace()[0]['function'] ?? '-',' valid=',json_encode($g->valid()); } }
function d2($g){ try { $g->current(); echo 'cur'; $g->next(); echo 'next', json_encode($g->valid()); $g->next(); echo 'next2'; } catch(Throwable $e){ echo ' X:',$e->getMessage(),'@',$e->getLine(),' valid=',json_encode($g->valid()); try { $g->next(); echo ' again=',json_encode($g->valid()); } catch(Throwable $e2){ echo ' X2:',$e2->getMessage(); } } }
function d3($g){ try { echo json_encode($g->send('s')); echo json_encode($g->send('t')); } catch(Throwable $e){ echo ' X:',$e->getMessage(),'@',$e->getLine(),' valid=',json_encode($g->valid()); } }
$i=0;
foreach(['d1','d2','d3'] as $d) foreach(['g1','g2','g3','g4','g5','g6','g7','g8','g9','g10','g11','g12'] as $f){ echo '#',++$i," $d $f "; $d($f()); echo "\n"; }
