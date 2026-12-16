<?php
class A { protected $collection = [1]; protected $initialized = true; } class Hk { public $k = 1; function __sleep(): array { return ["k"]; } } $x = new class {}; $a = [new Hk, &$x]; try { echo serialize($a); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
