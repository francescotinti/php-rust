<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } class W extends ArrayObject { public $p = 1; public $q = 2; function __sleep() { return ["p"]; } } echo serialize(new W([7])), "\n";
