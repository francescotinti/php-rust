<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo str_replace("\0", "~", serialize(new P(["k" => 1]))), "\n";
