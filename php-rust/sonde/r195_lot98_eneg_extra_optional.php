<?php
class A implements Countable {
    function count($mode = 0, ...$rest): int { return 1; }
}
echo count(new A), "\n";
