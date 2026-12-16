<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new ArrayIterator([3, 4]); $u = unserialize(serialize($o)); var_dump($u == $o, iterator_to_array($u)); $u = unserialize(serialize(new I(["a" => 1]))); var_dump($u->z, $u["a"]);
