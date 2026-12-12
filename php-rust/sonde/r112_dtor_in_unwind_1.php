<?php
class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { throw new Exception("d" . $this->n); } } function f() { $a = new D(1); $b = new D(2); throw new Exception("body"); } try { f(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }
