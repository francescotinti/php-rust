<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new P(["k" => 1]); $o->a = 7; $u = unserialize(serialize($o)); var_dump($u == $o, $u->a, $u->getArrayCopy());
