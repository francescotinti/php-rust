<?php
ini_set("log_errors","0");
class A extends ArrayObject {
    function offsetSet($k): void {}
}
echo "ok\n";
