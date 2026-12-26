<?php
class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class B { public $p; public $a = []; } $b = new B; $b->p = new D(1); echo ($b->p = new D(2))->n, " "; $b->a[0] = new D(3); echo ($b->a[0] = new D(4))->n, " "; echo "end";
