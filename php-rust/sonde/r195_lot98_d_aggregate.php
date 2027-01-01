<?php
class A implements IteratorAggregate {
    function getIterator() { return new ArrayIterator([]); }
}
echo "ok\n";
