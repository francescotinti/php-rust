<?php
class MyT extends Exception implements Throwable {}
class MyE extends ErrorException {
    function __construct() { parent::__construct("x", 0, 1, "f", 2); }
}
echo (new MyE)->getLine(), "\n";
