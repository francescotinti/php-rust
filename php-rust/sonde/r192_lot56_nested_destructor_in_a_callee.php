<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { public $b; function drop() { $this->b = null; echo "dropped "; } function __destruct() { echo "A1 "; $this->drop(); echo "A2 "; } } $a = new A; $a->b = new D(1); $a = null; echo "end";
