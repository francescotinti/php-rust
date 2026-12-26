<?php
class Box { public $v; } class T { function __destruct() { global $box; $box->v = null; } } function f($box) { $tmp = new T; var_dump($box->v = &$tmp); } $box = new Box; $box->v = new T; f($box); f($box); echo "end";
