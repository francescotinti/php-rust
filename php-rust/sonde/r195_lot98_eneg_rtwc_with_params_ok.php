<?php
class A extends ArrayObject {
    #[\ReturnTypeWillChange]
    function offsetGet($key) { return 1; }
    #[\ReturnTypeWillChange]
    function offsetSet($key, $value) {}
}
echo "ok\n";
