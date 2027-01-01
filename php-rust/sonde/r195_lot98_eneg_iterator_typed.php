<?php
class A implements Iterator {
    function current(): mixed { return 1; }
    function key(): mixed { return 1; }
    function next(): void {}
    function rewind(): void {}
    function valid(): bool { return false; }
}
foreach (new A as $v) {}
echo "ok\n";
