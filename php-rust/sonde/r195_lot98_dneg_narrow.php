<?php
class A implements IteratorAggregate {
    function getIterator(): ArrayIterator { return new ArrayIterator([]); }
}
echo "ok\n";
