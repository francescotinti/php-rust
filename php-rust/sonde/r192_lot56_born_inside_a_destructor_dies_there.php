<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { function __destruct() { echo "A1 "; $t = new D(1); $t = null; echo "A2 "; new D(2); echo "A3 "; } } $a = new A; $a = null; echo "end";
