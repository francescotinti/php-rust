<?php
function fe(int $x) { echo "[in fe]"; try { return $x + 1; } catch (Throwable $e) { return 'C'; } }
echo "#1 ";
echo fe(1.5), "\n";
set_error_handler(function($n, $s, $f, $l) { echo "[H L$l fn=", debug_backtrace()[1]['function'] ?? '-', "]"; return true; });
echo "#2 ";
echo fe(1.5), "\n";
set_error_handler(function($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
echo "#3 ";
try { echo fe(1.5), "\n"; } catch (ErrorException $e) { echo 'L', $e->getLine(), ' ', $e->getTrace()[0]['function'], "\n"; }
