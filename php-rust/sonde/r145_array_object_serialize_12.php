<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } var_dump(array_map(fn($v) => is_array($v) ? array_map(null, array_map(fn($k) => str_replace("\0", "~", (string) $k), array_keys($v)), $v) : $v, (new P([1]))->__serialize()));
