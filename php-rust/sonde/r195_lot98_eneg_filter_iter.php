<?php
class F extends FilterIterator {
    function accept(): bool { return true; }
}
foreach (new F(new ArrayIterator([1])) as $v) echo $v, "\n";
