<?php
function t($l,$f){ echo "#$l "; try { $r=$f(); echo json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function g5(){ try { yield 1; } catch (LogicException $e) { echo "in:", $e->getMessage(), " "; yield 9; } yield 10; }
function g6(){ try { yield 1; yield 2; } finally { echo "fin "; } }
function g7(){ try { $x = yield 1; echo "x=$x "; } catch (RuntimeException $e) { echo "no "; } yield 3; }
function inner(){ try { yield 'i1'; yield 'i2'; } catch (LogicException $e) { echo "ic "; yield 'i3'; return 'ir'; } }
function outer(){ $r = yield from inner(); echo "r=$r "; yield 'o1'; }
function inner2(){ yield 'j1'; yield 'j2'; }
function outer2(){ try { yield from inner2(); } catch (LogicException $e) { echo "oc "; yield 'o2'; } }
function inner3(){ try { yield 'k1'; } catch (LogicException $e) { echo "kc "; return 'kr'; } }
function outer3(){ $r = yield from inner3(); echo "r=$r "; yield 'o3'; yield 'o4'; }
function arr(){ try { yield from [1,2,3]; } catch (LogicException $e) { echo "ac "; yield 'a2'; } }
t(1, function(){ $g=g5(); $g->current(); $r=$g->throw(new LogicException('e')); return [$r, $g->key(), $g->valid(), $g->current()]; });
t(2, function(){ $g=g5(); $r=$g->throw(new LogicException('e')); return [$r, $g->valid()]; });
t(3, function(){ $g=g6(); $g->current(); try { $g->throw(new LogicException('e')); } catch (LogicException $e) { echo "out "; } return [$g->valid(), $g->current()]; });
t(4, function(){ $g=g7(); $g->current(); $g->throw(new LogicException('e')); });
t(5, function(){ $g=g7(); foreach ($g as $v) {} $g->throw(new LogicException('done')); });
t(6, function(){ $g=g5(); return $g->throw('str'); });
t(7, function(){ $g=outer(); $a=$g->current(); $b=$g->throw(new LogicException('e')); $g->next(); return [$a,$b,$g->current(),$g->key()]; });
t(8, function(){ $g=outer2(); $a=$g->current(); $b=$g->throw(new LogicException('e')); $g->next(); return [$a,$b,$g->valid()]; });
t(9, function(){ $g=outer3(); $a=$g->current(); $b=$g->throw(new LogicException('e')); $g->next(); return [$a,$b,$g->current()]; });
t(10, function(){ $g=arr(); $a=$g->current(); $b=$g->throw(new LogicException('e')); return [$a,$b,$g->key()]; });
t(11, function(){ $g=(function(){ $x=@(yield 1); yield 2; })(); $g->current(); try { $g->throw(new LogicException('t')); } catch(LogicException $e){ echo 'L'; } return $g->valid(); });
t(12, function(){ $g=(function(){ try { yield 1; } catch (Exception $e) { return 5; } })(); $g->current(); $r=$g->throw(new Exception('q')); return [$r, $g->valid(), $g->getReturn()]; });
t(13, function(){ $g=(function() use (&$g){ try { yield 1; } catch (Exception $e) { $g->throw(new Exception('re')); } })(); $g->current(); $g->throw(new Exception('q')); });
t(14, function(){ $m='throw'; $g=g5(); $g->current(); return [$g->$m(new LogicException('f')), method_exists($g,'throw'), is_callable([$g,'throw']), call_user_func([$g,'throw'], new LogicException('h'))]; });
t(15, function(){ $g=g5(); $g->current(); foreach ([1] as $x) { try { foreach ($g as $v) { $g->throw(new RuntimeException('rt')); } } catch (RuntimeException $e) { echo "c "; } } return $g->valid(); });
t(16, function(){ $g=g6(); $g->current(); $e=new LogicException('line'); try { $g->throw($e); } catch (LogicException $x) { return [$x===$e, $x->getLine()]; } });
