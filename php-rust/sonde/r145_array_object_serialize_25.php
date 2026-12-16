<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new M(["id" => 1, "n" => ["x" => new M([2])]]); $u = unserialize(serialize([$o, $o])); var_dump($u[0] === $u[1], $u[0] == $o, $u[0]["n"]["x"][0]);
