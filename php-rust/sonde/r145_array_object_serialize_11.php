<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } var_dump((new ArrayObject(["id" => 1]))->__serialize(), (new ArrayIterator([1]))->__serialize());
