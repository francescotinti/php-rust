<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $a = new ArrayObject(); $a["self"] = $a; $u = unserialize(serialize($a)); var_dump($u["self"] === $u, count($u));
