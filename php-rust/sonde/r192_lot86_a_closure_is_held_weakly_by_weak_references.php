<?php
$f = function () { return 1; }; $r = WeakReference::create($f); var_dump($r->get() === $f, WeakReference::create($f) === $r); $f(); $h = $f; unset($f); var_dump($r->get() === $h); unset($h); var_dump($r->get());
function gen() { yield 1; } $g = gen(); $r = WeakReference::create($g); var_dump($r->get() === $g); unset($g); var_dump($r->get());
$m = new WeakMap; $f = function () { }; $g = function () { }; $m[$f] = 'f'; $m[$g] = 'g'; var_dump(count($m), $m[$f]); unset($f); var_dump(count($m)); foreach ($m as $k => $v) { var_dump($k === $g, $v); } unset($g); var_dump(count($m));
