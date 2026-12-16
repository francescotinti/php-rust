<?php
class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } var_dump(unserialize('O:11:"ArrayObject":4:{i:0;i:0;i:1;a:2:{s:2:"id";i:1;s:1:"n";s:1:"b";}i:2;a:0:{}i:3;N;}')->getArrayCopy());
