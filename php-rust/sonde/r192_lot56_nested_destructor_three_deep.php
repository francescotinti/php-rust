<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { public $x; function __construct(public $n) {} function __destruct() { echo "[{$this->n} "; $this->x = null; echo "{$this->n}] "; } } $a = new A(1); $a->x = new A(2); $a->x->x = new D(3); $a = null; echo "end";
