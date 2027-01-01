<?php
set_error_handler(function ($n, $s, $f, $l) { echo "H:$n:$s:", basename($f), ":$l\n"; });
class A implements Countable {
    function count() { return 1; }
}
echo "ok\n";
