<?php
$m = new WeakMap; foreach ([function() use ($m) { $m[] = 1; }, function() use ($m) { $m[][1] = 1; }, function() use ($m) { $m[null] = 1; }, function() use ($m) { $m[1] = 1; }] as $f) { try { $f(); echo "ok\n"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } $ao = new ArrayObject; $ao[] = 1; var_dump(count($ao));
