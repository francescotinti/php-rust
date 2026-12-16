<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $i = new ArrayIterator([1, 2, 3]); $i->next(); $u = unserialize(serialize($i)); var_dump($u->key(), $u->current(), iterator_to_array($u));
