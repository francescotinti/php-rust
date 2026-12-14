<?php
class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $a = new A; $a->o->arr[0] = new B; $r = &$a->o->arr[0]->u; $a->o->arr[0]->u = 9; var_dump($r); });
