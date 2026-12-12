<?php
class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } function f() { $d = new D; echo intdiv(1, 0); } try { f(); } catch (Throwable $e) { echo ch($e); }
