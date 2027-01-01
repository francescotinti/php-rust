<?php
class A implements Iterator {
    function current(): never { throw new Exception("x"); }
    function key(): mixed { return 1; }
    function next(): void {}
    function rewind(): void {}
    function valid(): bool { return false; }
}
echo "ok\n";
