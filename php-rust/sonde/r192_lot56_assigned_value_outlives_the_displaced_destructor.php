<?php
class Box { public $value; } class T { public $n; function __construct() { static $c = 0; $this->n = ++$c; } function __destruct() { global $box; echo "d{$this->n} "; $box->value = null; } } function test($box) { var_dump($box->value = new T); echo "after "; } $box = new Box; $box->value = new T; test($box); test($box); echo "end";
