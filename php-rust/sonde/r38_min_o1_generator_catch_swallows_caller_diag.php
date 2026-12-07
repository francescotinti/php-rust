<?php
function g() { try { $x = yield 1; } catch (Throwable $e) { yield 'GEN CAUGHT ' . $e->getMessage(); } yield 9; }
set_error_handler(function ($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
$g = g(); $g->current();
echo "#1 "; try { echo max($u, $g->send(1)), "\n"; } catch (ErrorException $e) { echo "caller got: ", $e->getMessage(), "\n"; }
