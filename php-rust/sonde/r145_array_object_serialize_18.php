<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new M(["a" => 1]); $c = clone $o; $c["b"] = 2; var_dump(count($o), count($c), $o == $c, $o == new M(["a" => 1]));
