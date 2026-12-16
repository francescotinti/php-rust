<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo serialize(new ArrayIterator([1, 2])), "\n"; echo serialize(new I(["a" => 1])), "\n"; echo serialize(new RecursiveArrayIterator([[1]])), "\n";
