<?php
try { assert(0 && ($a = function (int $b = null, $c) { return "${x}"; })); } catch (\Throwable $e) { echo get_class($e), "\n"; } \assert(true || fn(int $z = null) => 1); function real(int $q = null) {} echo "ok\n";
