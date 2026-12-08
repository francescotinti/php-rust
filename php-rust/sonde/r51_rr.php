<?php
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
$G = null; $M = null;
set_error_handler(function($n,$s) { global $G, $M; echo "[h]"; if ($M) { $m = $M; $M = null; try { $r = $m($G); echo "ok:", json_encode($r); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(); } } return true; });
function g1(){ yield 1; echo $u; yield 2; return 9; }
foreach (['current','key','next','valid','rewind','getReturn'] as $m) t($m, function() use ($m) { global $G, $M; $G = g1(); $G->current(); $M = fn($g) => $g->$m(); $G->next(); return [$G->valid(), $G->current()]; });
t('send', function() { global $G, $M; $G = g1(); $G->current(); $M = fn($g) => $g->send(5); $G->next(); return [$G->valid(), $G->current()]; });
t('throw', function() { global $G, $M; $G = g1(); $G->current(); $M = fn($g) => $g->throw(new Exception('x')); $G->next(); return [$G->valid(), $G->current()]; });
t('foreach', function() { global $G, $M; $G = g1(); $G->current(); $M = function($g) { foreach ($g as $v) { echo "v$v"; } }; $G->next(); return [$G->valid(), $G->current()]; });
t('yf', function() { global $G, $M; $G = g1(); $G->current(); $M = function($g) { $h = (function() use ($g) { yield from $g; })(); return $h->current(); }; $G->next(); return [$G->valid(), $G->current()]; });
t('first', function() { global $G, $M; $G = (function(){ echo $u; yield 1; })(); $M = fn($g) => $g->current(); return $G->current(); });
t('first-next', function() { global $G, $M; $G = (function(){ echo $u; yield 1; })(); $M = fn($g) => $g->next(); return $G->current(); });
t('self', function() { $g = (function() use (&$g) { yield 1; yield $g->current(); yield $g->valid(); try { $g->next(); } catch (Error $e) { yield $e->getMessage(); } try { $g->send(1); } catch (Error $e) { yield $e->getMessage(); } try { $g->throw(new Exception); } catch (Error $e) { yield $e->getMessage(); } try { $g->rewind(); yield 'rw-ok'; } catch (Throwable $e) { yield $e->getMessage(); } try { foreach ($g as $x) {} } catch (Throwable $e) { yield $e->getMessage(); } })(); return iterator_to_array($g, false); });
t('ret', function() { global $G, $M; $G = (function(){ yield 1; return $u; })(); $G->current(); $M = fn($g) => [$g->valid(), $g->getReturn()]; $G->next(); return [$G->valid(), $G->getReturn()]; });
t('destroy', function() { global $G, $M; $G = (function(){ try { yield 1; echo $u; yield 2; } finally { echo "[fin]"; } })(); $G->current(); $M = function($g) { global $G; $G = null; return 'unset'; }; $G->next(); return isset($G); });
