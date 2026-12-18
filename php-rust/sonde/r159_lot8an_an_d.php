<?php
class P { private $a = 1; protected $p = 2; function d() { var_dump($this); print_r($this); var_dump(get_object_vars($this)); } } (new P)->d(); $o = new stdClass; $o->{"x"} = 1; var_dump($o); $c = clone new class { private $z = 5; function g() { return $this->z; } }; var_dump($c->g());
