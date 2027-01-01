<?php
ini_set("log_errors","0");
class A extends ArrayObject {
    function count() {}
    function offsetSet() {}
}
echo "ok\n";
