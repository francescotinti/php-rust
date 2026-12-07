<?php
set_error_handler(function($n,$s,$f,$l){ throw new ErrorException($s,0,$n,$f,$l); });
function r1(){ try { return $u; } catch(ErrorException $e){ return 'caught'; } }
function r2(){ try { return $u; } finally { echo '[fin]'; } }
function r3(){ try { return $u; } catch(ErrorException $e){ return 'caught'; } finally { echo '[fin]'; } }
function r4(){ try { throw new LogicException('x'); } catch(LogicException $e){ try { return $u; } catch(ErrorException $e){ return 'caught'; } } }
function r5(){ try { try { return $u; } finally { echo '[fin]'; } } catch(ErrorException $e){ return 'caught-outer'; } }
function r6(){ try { yield 1; return $u; } catch(ErrorException $e){ yield 'caught'; } }
function &r7(){ try { return $u; } catch(ErrorException $e){ static $s='caught'; return $s; } }
function r8(){ $f = function(){ try { return $u; } catch(ErrorException $e){ return 'caught'; } }; return $f(); }
function r9(){ try { $a=[]; return $a['k']; } catch(ErrorException $e){ return 'caught'; } }
function r10(){ try { return r1x(); } catch(ErrorException $e){ return 'caught-in-caller'; } }
function r1x(){ try { return $u; } catch(LogicException $e){ return 'no'; } }
class C { function m(){ try { return $u; } catch(ErrorException $e){ return 'caught'; } } }
foreach(['r1','r2','r3','r4','r5','r7','r8','r9','r10'] as $i=>$f){ echo '#',$i+1,' '; try { $v = $f(); echo $v; } catch(Throwable $e){ echo 'ESCAPED ', $e->getMessage(); } echo "\n"; }
echo '#10 '; try { $g=r6(); foreach($g as $v) echo $v; echo $g->getReturn(); } catch(Throwable $e){ echo 'ESCAPED ', $e->getMessage(); } echo "\n";
echo '#11 '; try { echo (new C)->m(); } catch(Throwable $e){ echo 'ESCAPED ', $e->getMessage(); } echo "\n";
