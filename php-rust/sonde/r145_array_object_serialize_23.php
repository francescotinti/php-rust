<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo json_encode(new ArrayObject(["a" => 1])), json_encode(new M([1, 2])), "\n";
