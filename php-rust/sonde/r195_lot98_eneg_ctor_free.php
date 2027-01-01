<?php
class A extends ArrayObject {
    function __construct(string $a, int $b) { parent::__construct([$a, $b]); }
}
echo count(new A("x", 1)), "\n";
