<?php
function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
function gen() { yield 1; }
$g = gen(); $rg = new ReflectionGenerator($g);
t(fn() => $rg->isClosed());
foreach ($g as $_) {}
t(fn() => $rg->isClosed());
foreach (['getExecutingLine', 'getExecutingFile', 'getThis', 'getFunction', 'getExecutingGenerator', 'getTrace'] as $m) { t(fn() => $rg->$m()); }
t(fn() => new ReflectionGenerator($g));
