<?php
class A extends ArrayObject {
    function getIterator(): ArrayIterator { return new ArrayIterator([]); }
    function count(): int { return 0; }
}
echo "ok\n";
