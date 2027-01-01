<?php
class A extends ArrayIterator {
    function current(): ?int { return 1; }
    function key(): int { return 1; }
}
echo "ok\n";
