<?php
ini_set("log_errors","0");
class A extends ArrayObject {
    function offsetSet() {}
    function count() {}
}
echo "ok\n";
