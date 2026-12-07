<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), "\n"; } }

function fi(int $x) { try { return $x + 1; } catch (Throwable $e) { return 'C'; } }
function ff(int $x, int $y = 2) { try { return $x + $y; } finally { } }
function fs(string ...$r) { try { return implode(',', $r); } finally { } }
function fn2(int $x) { return $x + 1; }
function fg(int $x) { try { yield $x; } finally { } }
function fd($a = [] . 'x') { try { return $a; } finally { } }
function fb(int|bool $x) { try { return $x; } finally { } }
function fr(int $x): int { try { return $x; } finally { } }
function fret($x): int { try { return $x; } finally { } }
class T { public int $p = 0; function __construct(int $x = 0) { try { $this->p = $x; } finally { } } function m(int $x) { try { return $x; } catch (Throwable $e) { return 'MC'; } } static function s(int $x) { try { return $x; } finally { } }
  function __invoke(int $x) { try { return $x; } finally { } } function setp($v) { try { $this->p = $v; return $this->p; } catch (Throwable $e) { return 'PC'; } } }
#[\Deprecated('old')] function od() { try { return 'od'; } catch (Throwable $e) { return 'ODC'; } }
class DM { #[\Deprecated] function m() { try { return 'dm'; } catch (Throwable $e) { return 'DMC'; } } #[\Deprecated] static function s() { try { return 'ds'; } finally { } } }
set_error_handler(function($n,$s,$f,$l){ echo "[", substr($s,0,30), " L$l ", basename($f), " bt=", implode('<', array_map(fn($x) => $x['function'], array_slice(debug_backtrace(), 1, 4))), "]"; return true; });

t(1, function() { return fi(1.5); });
t(2, function() { return fi("7"); });
t(3, function() { return fi("1.5"); });
t(4, function() { return ff(2.5, 3.5); });
t(5, function() { return ff(y: 3.5, x: 1); });
t(6, function() { return fn2(1.5); });
t(7, function() { return iterator_to_array(fg(1.5)); });
t(8, function() { $g = fg(2.5); return $g->current(); });
t(9, function() { return fd(); });
t(10, function() { return fb(1.5); });
t(11, function() { return fr(3.5); });
t(12, function() { return fret(3.5); });
t(13, function() { return (new T(1.5))->p; });
t(14, function() { return (new T)->m(1.5); });
t(15, function() { return T::s(1.5); });
t(16, function() { return (new T)(1.5); });
t(17, function() { return (new T)->setp(1.5); });
t(18, function() { return call_user_func('fi', 1.5); });
t(19, function() { return call_user_func_array('ff', ['y' => 1.5, 'x' => 2.5]); });
t(20, function() { return array_map('fi', [1.5, 2.5]); });
t(21, function() { $f = fi(...); return $f(1.5); });
t(22, function() { return od(); });
t(23, function() { return (new DM)->m(); });
t(24, function() { return DM::s(); });
t(25, function() { return $u . od(); });
t(26, function() { return od() . fi(1.5); });
t(27, function() { return fi(1.5) . od(); });
t(28, function() { return fi(fi(1.5) + 0.5); });
t(29, function() { $a = [1]; return fi("$a" === 'Array' ? 1.5 : 0); });
t(30, function() { return fi(...[1.5]); });
t(31, function() { return (new ReflectionFunction('fi'))->invoke(1.5); });
t(32, function() { return fi(x: 1.5); });
t(33, function() { return [fi(1.5), fi(2.5)]; });
t(34, function() { return fi(null ?? 1.5) + fn2(2.5); });
t(35, function() { return array_map(fn(int $x) => $x, [1.5]); });
