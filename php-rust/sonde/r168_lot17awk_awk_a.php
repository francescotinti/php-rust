<?php
class P { public $a = 1; protected $b = 2; private $c = 3; } class Q extends P { private $c = 4; public $z; } $o = new Q; $o->dyn = 1; array_walk($o, function ($v, $k) { var_dump(bin2hex($k)); });
