<?php
class A { protected $collection = [1]; protected $initialized = true; } class S { public $n; function __construct($n) { $this->n = $n; } function __sleep(): array { echo "sleep ", $this->n, "\n"; return ["n"]; } } try { echo serialize([new S(1), new class {}, new S(2)]); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
