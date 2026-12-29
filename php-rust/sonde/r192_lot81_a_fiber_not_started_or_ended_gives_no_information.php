<?php
$f = new Fiber(function () { Fiber::suspend(1); });
$r = new ReflectionFiber($f);
$all = ['getTrace', 'getExecutingFile', 'getExecutingLine', 'getCallable', 'getFiber'];
foreach ($all as $m) { try { $v = $r->$m(); echo $m, ' ok ', is_object($v) ? get_class($v) : gettype($v), "\n"; } catch (Throwable $e) { echo $m, ' ', get_class($e), ': ', $e->getMessage(), "\n"; } }
$f->start();
foreach (['getExecutingLine', 'getCallable'] as $m) { try { $v = $r->$m(); echo $m, ' ok ', is_object($v) ? get_class($v) : $v, "\n"; } catch (Throwable $e) { echo $m, ' ', get_class($e), ': ', $e->getMessage(), "\n"; } }
$f->resume();
foreach ($all as $m) { try { $v = $r->$m(); echo $m, ' ok ', is_object($v) ? get_class($v) : gettype($v), "\n"; } catch (Throwable $e) { echo $m, ' ', get_class($e), ': ', $e->getMessage(), "\n"; } }
