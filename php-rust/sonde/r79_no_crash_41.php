<?php
set_exception_handler(function ($e) { echo "handler ", $e->getMessage(), "\n"; }); class T { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo $this->n, "\n"; throw new Exception("x" . $this->n); } } $a = new T(1); $b = new T(2); $c = new T(3); $c->s = $c; echo "e\n";
