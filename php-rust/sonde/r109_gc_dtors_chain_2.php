<?php
class F { public $f; public $n; function __construct($n) { $this->n = $n; } function __destruct() { throw new Exception("ex" . $this->n); } } $a = new F(1); $b = new F(2); $c = new F(3); $a->f = $b; $b->f = $c; $c->f = $a; unset($a, $b, $c); try { gc_collect_cycles(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }
