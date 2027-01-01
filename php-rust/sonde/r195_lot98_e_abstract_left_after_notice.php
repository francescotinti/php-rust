<?php
ini_set("log_errors","0");
class A implements Iterator {
    function current() {}
}
echo "ok\n";
