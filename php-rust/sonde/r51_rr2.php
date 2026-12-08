<?php
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t('self-yf', function(){ $g = (function() use (&$g) { yield 1; yield from $g; })(); return iterator_to_array($g, false); });
t('self-yf-first', function(){ $g = (function() use (&$g) { yield from $g; })(); return iterator_to_array($g, false); });
set_error_handler(function($n,$s,$f,$l){ $bt = debug_backtrace(); echo "[", $s, "@", $l, "/", $bt[1]['function'] ?? '-', "]"; return true; });
function ga(){ yield $u; yield 2; return $r; }
function drv(){ $g = ga(); $o = []; foreach ($g as $k => $v) { $o[] = [$k, $v]; } $o[] = $g->getReturn(); return $o; }
t('plain', 'drv');
t('throwh', function(){ set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { $g = ga(); $g->current(); } catch (ErrorException $e) { echo "caught:", $e->getMessage(), '/', $e->getTrace()[0]['function'] ?? '-'; } $r = [$g->valid()]; restore_error_handler(); return $r; });
t('throwret', function(){ $g = (function(){ yield 1; return $zz; })(); $g->current(); set_error_handler(function($n,$s){ throw new ErrorException($s); }); try { $g->next(); } catch (ErrorException $e) { echo "caught:", $e->getMessage(); } restore_error_handler(); try { return [$g->valid(), $g->getReturn()]; } catch (Exception $e) { return $e->getMessage(); } });
