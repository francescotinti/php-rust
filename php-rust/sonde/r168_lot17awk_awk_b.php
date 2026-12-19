<?php
class P { public $a = 1; protected $b = 2; private $c = 3; } $p = new P; array_walk($p, function (&$v, $k) { $v = strlen($k); }); var_dump($p);
