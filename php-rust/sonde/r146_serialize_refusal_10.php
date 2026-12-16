<?php
class A { protected $collection = [1]; protected $initialized = true; } $o = new class { public $a = 1; function __sleep(): array { echo "called\n"; return ["a"]; } }; try { echo serialize($o); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
