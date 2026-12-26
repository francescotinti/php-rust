<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class B { public $p; } function f(...$x) { echo "f "; } $b = new B; $b->p = new D(1); f(new D(9), $b->p = new D(2), new D(8)); echo "after "; $b = null; echo "end";
