<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { function __destruct() { throw new Exception("x"); } } function f() { $a = new A; $d = new D(1); } try { f(); } catch (Exception $e) { echo "c "; } $k = new D(2); $k = null; echo "end";
