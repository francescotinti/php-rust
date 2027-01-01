<?php
class A extends ArrayObject {
    function count() { return 1; }

    function offsetGet($k) { return 1; }
}
echo "ok\n";
