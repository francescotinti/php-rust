<?php
set_error_handler(function ($n, $s) { echo "H\n"; return false; });
class A implements Countable {
    function count() { return 1; }
}
echo "ok\n";
