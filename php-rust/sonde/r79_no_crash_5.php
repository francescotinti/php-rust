<?php
class L { public $n; function __construct($n) { $this->n = $n; } function __destruct() { global $log; $log[] = $this->n; echo implode(",", $log), "\n"; } } $log = []; $x = new L(1); $y = new L(2); $z = [new L(3), new L(4)]; $c = new L(5); $c->self = $c;
