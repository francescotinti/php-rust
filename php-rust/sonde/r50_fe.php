<?php
echo "fe";
foreach (null as $v) {}
$s = 'x'; foreach ($s as $k => $v) {}
foreach (5 as $v) {}
foreach (1.5 as $v) {}
foreach (true as $v) {}
function f(){ return false; }
foreach (f() as $v) { echo "no"; }
foreach ($undef as $v) {}
$n = null; foreach ($n as &$v) {}
foreach ($undef2 as &$v) {}
var_dump($undef2 ?? 'unset');
foreach ($a['x'] as &$v) {}
var_dump($a ?? 'unset');
echo "done\n";
