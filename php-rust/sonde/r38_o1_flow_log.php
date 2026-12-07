<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 50), "\n"; } }
function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
class D { public $n; function __construct($n = 'd') { $this->n = $n; } function __destruct() { try { echo "[dtor {$this->n}]"; } finally { echo '[df]'; } } function __toString() { try { return 'D' . w(); } finally { } } }
$LOG = []; set_error_handler(function($n,$s,$f,$l) use (&$LOG) { $LOG[] = $s; return true; });
register_shutdown_function(function () use (&$LOG) { try { echo "shutdown ", count($LOG), "\n"; } finally { echo "sf\n"; } });
t(1, function() { $o = []; foreach ([1,2,3] as $i) { try { if ($i == 2) continue; $o[] = $i; } finally { $o[] = 'f'; } } return $o; });
t(2, function() { $o = []; foreach ([1,2,3] as $i) { $x = w(); try { if ($i == 2) break; $o[] = $i; } catch (ErrorException $e) { $o[] = 'c'; } } return $o; });
t(3, function() { $o = []; for ($i = 0; $i < 3; $i++) { try { $x = un(); echo "<$i>"; } catch (ErrorException $e) { $o[] = 'c' . $i; continue; } $o[] = $i; } return $o; });
t(4, function() { try { echo 'a'; $x = w(); echo 'b'; } catch (ErrorException $e) { return 'caught'; } finally { echo '[fin]'; } return 'end'; });
t(5, function() { try { try { $x = w(); echo 'in'; } finally { echo '[f1]'; } } catch (ErrorException $e) { return 'outer caught'; } return 'end'; });
t(6, function() { try { $x = w(); echo 'x'; } catch (ErrorException $e) { try { $y = un(); echo 'y'; } catch (ErrorException $e2) { return 'second'; } return 'first'; } return 'none'; });
t(7, function() { $i = 0; a: $i++; try { if ($i < 3) goto a; } finally { echo "[f$i]"; } return $i; });
t(8, function() { $i = 0; while (true) { try { $i++; if ($i > 2) return $i; } finally { echo "[f$i]"; } } });
t(9, function() { try { return 'body'; } finally { echo '[fin]'; } });
t(10, function() { try { throw new Exception('e'); } catch (Exception $e) { echo 'c'; $x = w(); echo 'd'; } finally { echo '[fin]'; } return 1; });
t(11, function() { try { throw new Exception('e'); } catch (Exception $e) { try { throw $e; } catch (Exception $e2) { return 'rethrown ' . $e2->getMessage(); } } });
t(12, function() { $g = (function () { try { $x = w(); yield 1; echo 'g2'; yield 2; } finally { echo '[gfin]'; } })(); $o = []; foreach ($g as $v) { $o[] = $v; } return $o; });
t(13, function() { $g = (function () { try { yield 1; yield 2; } finally { echo '[gfin]'; } })(); $g->current(); $g = null; echo 'after'; return 1; });
t(14, function() { $g = (function () { try { yield 1; } catch (Exception $e) { echo '[gc ' . $e->getMessage() . ']'; yield 5; } })(); $g->current(); return $g->throw(new Exception('in')); });
t(15, function() { $d = new D('a'); $x = w(); $d = null; echo 'z'; return 1; });
t(16, function() { $d = new D('s'); echo 'p'; return (string) $d; });
t(17, function() { try { } catch (Exception $e) { } return 'empty'; });
t(18, function() { $x = w(); try { } finally { } echo 'e'; return 1; });
t(19, function() { ob_start(function ($b) { try { return strtoupper($b); } catch (Exception $e) { return 'x'; } }); echo 'buf'; $x = w(); ob_end_flush(); return 1; });
t(20, function() { ob_start(); $x = w(); try { echo 'in'; } finally { $s = ob_get_clean(); } return $s; });
t(21, function() { $r = eval('try { $x = w(); echo "ev"; return 1; } catch (ErrorException $e) { return "evc"; }'); return $r; });
t(22, function() { $x = @w(); try { echo 'q'; } finally { } return error_get_last()['message'] ?? null; });
t(23, function() { $x = w(); try { echo 'q'; } finally { } return error_get_last()['message'] ?? null; });
t(24, function() { $n = 0; do { try { $n++; if ($n < 3) continue; break; } finally { echo "[$n]"; } } while (true); return $n; });
t(25, function() { switch (1) { case 1: try { $x = un(); echo 's'; break; } finally { echo '[sf]'; } } return 1; });
t(26, function() { $f = function () { try { return w(); } finally { echo '[cf]'; } }; return $f() . $f(); });
t(27, function() { try { $x = w(); throw new LogicException('L'); } catch (LogicException $e) { return 'logic'; } catch (ErrorException $e) { return 'ee'; } });
t(28, function() { $a = [3,1,2]; usort($a, function ($x, $y) { try { return $x <=> $y; } finally { } }); $q = w(); try { echo 'u'; } catch (ErrorException $e) { return 'no'; } return $a; });
t(29, function() { try { $x = w(); } catch (ErrorException $e) { return 'c1'; } try { $y = un(); } catch (ErrorException $e) { return 'c2'; } return 'r'; });
t(30, function() { $s = ''; foreach ([1, 2] as $i) { try { $s .= $i; $x = w(); } catch (ErrorException $e) { $s .= 'c'; } finally { $s .= 'f'; } } return $s; });
t(31, function() { try { $x = w(); } finally { echo '[only fin]'; } return 'r'; });
t(32, function() { use_stmt: try { echo 'L'; } finally { } return 1; });
