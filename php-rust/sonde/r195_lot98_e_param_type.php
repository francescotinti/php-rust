<?php
ini_set("log_errors","0");
class A implements ArrayAccess {
    function offsetGet(int $k): mixed { return 1; }
    function offsetSet($k, $v): void {}
    function offsetExists($k): bool { return true; }
    function offsetUnset($k): void {}
}
echo "ok\n";
