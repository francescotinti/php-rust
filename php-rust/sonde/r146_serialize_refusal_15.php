<?php
class A { protected $collection = [1]; protected $initialized = true; } class Hk { public $k = 1; function __sleep(): array { return ["k"]; } } $s = new stdClass; $s->in = [new class {}]; try { echo serialize([new Hk, $s]); } catch (Exception $e) { echo $e->getMessage(), "\n"; }
