<?php
class A extends ArrayIterator {
    function current(): mixed { return 1; }
}
class B extends A {
    function current(): int { return 2; }
}
echo "ok\n";
