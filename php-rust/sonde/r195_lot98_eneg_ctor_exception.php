<?php
class E extends Exception {
    function __construct(array $ctx) { parent::__construct("m"); }
}
echo (new E([]))->getMessage(), "\n";
