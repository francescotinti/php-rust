<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { function __destruct() { echo "[ "; try { foreach ([new D(1)] as $v) { unset($v); throw new Exception("q"); } } catch (Exception $e) { echo "c "; } echo "] "; } } $a = new A; $a = null; echo "end";
