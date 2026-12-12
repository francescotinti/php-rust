<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = ["x" => ["y" => ["z" => new Dv("3lvl")]]]; unset($a["x"]["y"]); echo "mid\n"; unset($a["nope"]["y"]); echo "missing\n";
