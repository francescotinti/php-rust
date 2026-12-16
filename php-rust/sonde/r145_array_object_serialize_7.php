<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new M(["id" => 1]); $u = unserialize(serialize($o)); var_dump(get_class($u), $u == $o, $u->getArrayCopy());
