<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new ArrayObject([1]); @$o->dyn = 5; echo serialize($o), "\n";
