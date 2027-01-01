<?php
ini_set("log_errors","0");
class A extends DateTime {
    function createFromFormat($f, $d, $z = null): DateTime|false { return false; }
}
echo "ok\n";
