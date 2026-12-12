<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [1 => new Dv("thrower")]; try { unset($a[1]); throw new Exception("x"); } catch (Exception $e) { echo "caught\n"; }
