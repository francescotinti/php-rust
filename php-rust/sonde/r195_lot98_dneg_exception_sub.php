<?php
class MyE extends RuntimeException {}
class MyE2 extends MyE {
    function __construct($m) { parent::__construct($m); }
}
echo (new MyE2("x"))->getMessage(), "\n";
