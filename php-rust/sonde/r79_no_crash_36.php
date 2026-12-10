<?php
set_exception_handler(function ($e) { echo "handler ", $e->getMessage(), "\n"; }); class T { function __destruct() { throw new Exception("x"); } } $t = new T; echo "e\n";
