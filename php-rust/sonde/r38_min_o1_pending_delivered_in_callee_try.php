<?php
function k() {
  try { $z = 1; } catch (Exception $e) {}
  return 2;
}
echo "#1 "; echo $u . k(), "\n";
set_error_handler(function ($n, $s, $f, $l) { echo "[$s line $l in ", debug_backtrace()[1]['function'] ?? 'main', "]"; return true; });
echo "#2 "; echo max($u, k()), "\n";
set_error_handler(function ($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
echo "#3 "; try { echo strlen($u . k()), "\n"; } catch (ErrorException $e) { echo "line ", $e->getLine(), "\n"; }
