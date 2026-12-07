<?php
function w() { return "5 apples" + 1; }
function un() { $a = []; return $a['nokey']; }
$n = 0;
set_error_handler(function($no, $s, $f, $l) use (&$n) { $GLOBALS['log'][] = substr($s, 0, 12); if (!$n++) { $x = "9 q" + 1; } return true; });
echo "#1 "; $x = w(); $y = un(); echo json_encode($log), "\n";
