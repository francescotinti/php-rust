<?php
class A implements Countable {
    #[\ReturnTypeWillChange]
    function count() { return 1; }
}
echo "ok\n";
