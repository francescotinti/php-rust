<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), ' in ', ($e->getTrace()[0]['function'] ?? '-'), "\n"; } }
function k() { try { $z = 1; } catch (Exception $e) {} return 2; }
function kc() { try { $z = 1; } catch (Throwable $e) { return 'SWALLOWED'; } return 2; }
function kf() { try { return 5; } finally { $q = 1; } }
function g1() { try { $x = yield 1; } catch (Throwable $e) { yield 'GEN CAUGHT ' . $e->getMessage(); } yield 9; }
function g2() { $n = 0; while (true) { try { $x = yield $n; $n++; } catch (Throwable $e) { $n = 'GEN CAUGHT'; } } }
class K { public $p = 1; static function s() { try { return 3; } finally { } } function m() { try { $a = 1; } finally { $b = 2; } return 4; } function __toString() { try { return 'S'; } catch (Exception $e) { return 'x'; } }
  function __get($n) { try { return 'G'; } finally {} } function __destruct() { try { $a = 1; } catch (Exception $e) {} } function __invoke() { try { return 'I'; } finally {} } }
spl_autoload_register(function ($c) { try { if ($c === 'Auto') { eval('class Auto { const C = 7; static function v() { return 8; } }'); } } catch (Throwable $e) { echo '[AUTOLOAD CAUGHT]'; } });
set_error_handler(function($n,$s,$f,$l){ echo "[H $s L$l f=", basename($f), " fn=", (debug_backtrace()[1]['function'] ?? '-'), "]"; return true; });
t(1, function() { return max($u, k()); });
t(2, function() { return sprintf('%s|%s', $u, k()); });
t(3, function() { return str_repeat('a', (int) ($u . k())); });
t(4, function() { echo $u . k(); return 1; });
t(5, function() { print $u . kf(); return 1; });
t(6, function() { return strlen($u . K::s()); });
t(7, function() { return strtoupper($u . (new K)->m()); });
t(8, function() { return trim($u . new K); });
t(9, function() { return implode(',', [$u, kc()]); });
t(10, function() { $g = g1(); $g->current(); return max($u, $g->send(1)); });
t(11, function() { $g = g2(); $g->current(); $r = max($u, $g->send(1)); return [$r, $g->current()]; });
t(12, function() { $g = g1(); $g->current(); return [intval($u . $g->send(1)), $g->current()]; });
t(13, function() { return count([$u, Auto::C]); });
t(14, function() { $o = new K; return strlen($u . $o->magic); });
t(15, function() { $o = new K; return strlen($u . $o()); });
t(16, function() { $a = [1]; return strlen("$a" . k()); });
t(17, function() { return strlen($u . eval('try { return 5; } catch (Exception $e) {}')); });
t(18, function() { return strlen($u . (function() { try { return 'c'; } finally {} })()); });
t(19, function() { $o = new K; $o = max($u, k()); return $o; });
t(20, function() { return abs($u + k()); });
t(21, function() { return in_array($u, [k()]); });
t(22, function() { return array_sum([$u, call_user_func('k')]); });
t(23, function() { return array_sum(array_map(fn($v) => $v + k(), [$u, 1])); });
t(24, function() { $s = 'ab'; return strlen($s . $u . k()); });
t(25, function() { return strlen($u . k()) . ':' . error_get_last()['line']; });
t(26, function() { return strlen(k() . $u); });
t(27, function() { return strlen($u) + k(); });
t(28, function() { return strlen($u . @k()); });
t(29, function() { return @strlen($u . k()); });
t(30, function() { static $n = 0; $f = new Fiber(function() { try { $x = Fiber::suspend(1); } catch (Throwable $e) { return 'FIBER CAUGHT'; } return 'fib'; }); $f->start(); $f->resume(max($u, 2)); return $f->getReturn(); });
