<?php
function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
function f2() { try { $x = w(); return 5; } finally { try { $y = un(); } catch (ErrorException $e) { return 'c2'; } } }
set_error_handler(function($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); });
echo "#1 "; try { echo f2(), "\n"; } catch (ErrorException $e) { echo 'escaped: ', $e->getMessage(), "\n"; }
