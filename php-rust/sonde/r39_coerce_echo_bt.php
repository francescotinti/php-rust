<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', substr($e->getMessage(), 0, 60), ' @', $e->getLine(), "\n"; } }

function fe(int $x) { echo "[in fe]"; try { return $x + 1; } catch (Throwable $e) { return 'C'; } }
function fne(int $x) { echo "[in fne]"; return $x + 1; }
function fp(int $x) { print "[in fp]"; if ($x) { try { return $x; } finally { } } return 0; }
function fgen(int $x) { echo "[in fgen]"; try { yield $x; } finally { } }
class T { function m(int $x) { echo "[in m]"; try { return $x; } catch (Throwable $e) { return 'MC'; } } static function s(int $x) { echo "[in s]"; try { return $x; } finally { } } function __construct(int $x = 0) { echo "[ctor]"; try { $y = $x; } finally { } } }
set_error_handler(function($n,$s,$f,$l){ echo "[", substr($s,0,30), " L$l ", basename($f), " bt=", implode('<', array_map(fn($x) => $x['function'], array_slice(debug_backtrace(), 1, 4))), "]"; return true; });

t(1, function() { return fe(1.5); });
t(2, function() { return fne(1.5); });
t(3, function() { return fp(1.5); });
t(4, function() { return iterator_to_array(fgen(1.5)); });
t(5, function() { return (new T)->m(1.5); });
t(6, function() { return T::s(1.5); });
t(7, function() { new T(1.5); return 1; });
t(8, function() { return fe("1.5"); });
t(9, function() { return call_user_func('fe', 1.5); });
t(10, function() { return array_map('fe', [1.5]); });
