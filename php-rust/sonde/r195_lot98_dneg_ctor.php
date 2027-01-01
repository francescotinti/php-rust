<?php
class A extends ArrayObject {
    function __construct() { parent::__construct([]); }
}
echo count(new A), "\n";
