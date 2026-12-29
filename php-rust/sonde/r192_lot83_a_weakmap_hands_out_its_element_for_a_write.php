<?php
$m = new WeakMap; $o = new stdClass; $m[$o] = 41; $m[$o]++; $m[$o] += 5; echo $m[$o], "\n";
$m[$o] = []; $m[$o][] = 1; $m[$o]['k']['j'] = 2; echo json_encode($m[$o]), "\n";
function addone(&$x) { $x++; } $m[$o] = 5; addone($m[$o]); echo $m[$o], "\n";
$r = &$m[$o]; $r = 9; unset($r); echo $m[$o], "\n";
try { $p = new stdClass; $m[$p][] = 1; } catch (Error $e) { echo get_class($e), ': ', preg_replace('/#\d+/', '#N', $e->getMessage()), "\n"; }
$m[$o] = [3, 1, 2]; sort($m[$o]); echo json_encode($m[$o]), "\n";
$m[$o] = [1, 2]; unset($m[$o][0]); echo json_encode($m[$o]), "\n";
echo json_encode(in_array('__offsetRef', get_class_methods($m))), count($m), "\n";
