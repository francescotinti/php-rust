<?php
error_reporting(E_ALL & ~E_DEPRECATED);
class A implements Countable {
    function count() { return 1; }
}
echo "ok\n";
