<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $GLOBALS["g"] = [1 => new Dv("glob")]; unset($GLOBALS["g"][1]); echo "after\n";
