<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new ArrayObject([9]); $o->__unserialize([0, ["a" => 1], ["q" => 2]]); var_dump($o->getArrayCopy(), $o->q);
