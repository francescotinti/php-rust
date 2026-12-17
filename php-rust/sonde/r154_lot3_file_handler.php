<?php
set_error_handler(function ($n, $s, $f, $l) { echo "[$n] $s @", basename($f), ":$l\n"; return true; }); function f(int $a = null) {} echo "ok\n";
