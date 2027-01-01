<?php
class A implements ArrayAccess {
    function offsetGet($k): mixed { return 1; }
    function offsetSet($k, $v): void {}
    function offsetExists(mixed $k): bool { return true; }
    function offsetUnset($k): void {}
}
echo "ok\n";
