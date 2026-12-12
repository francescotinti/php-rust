<?php
class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} class W { private $e = []; function set($k, $v) { $this->e[$k] = [1, $v]; } function del($k) { unset($this->e[$k]); } } $w = new W; $w->set(5, new Dv("u")); echo "set\n"; $w->del(5); echo "removed\n";
