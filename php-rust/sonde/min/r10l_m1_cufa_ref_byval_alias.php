<?php
// by-value parameter aliased to the caller's variable when the args array carries a string key and a reference element
function f($a, $b = 2) { $a = 99; return "f"; }
$x = 1; call_user_func_array('f', ['a' => &$x]); echo "#1 ", $x, "\n";           // oracle/s192: 1
$y = 1; call_user_func_array('f', [&$y, 'b' => 5]); echo "#2 ", $y, "\n";         // oracle/s192: 1
$d = ['a' => 'T']; foreach ($d as &$v) {} unset($v);
call_user_func_array('f', $d); echo "#3 ", $d['a'], "\n";                         // oracle/s192: T
function v($a, ...$r) { $r['k'] = 0; return 1; }
$z = 5; call_user_func_array('v', [1, 'k' => &$z]); echo "#4 ", $z, "\n";         // oracle/s192: 5
