<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $i = new ArrayObject(["x" => new ArrayObject([1])]); echo serialize($i), "\n"; echo serialize([new M([1]), new M([2])]), "\n";
