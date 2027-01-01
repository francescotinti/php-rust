<?php
ini_set("log_errors","0");
class A extends DateTime {
    function __unserialize(array $d) {}
}
echo "ok\n";
