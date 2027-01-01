<?php
ini_set("log_errors","0");
class A extends ArrayIterator {
    function current(int $x): mixed { return 1; }
}
echo "ok\n";
