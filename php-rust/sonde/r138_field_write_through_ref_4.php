<?php
class B { public int $i = 1; public mixed $m = null; public $u = 0; public array $arr = []; } class A { public ?B $o = null; public $d; function __construct() { $this->o = new B; $this->d = new stdClass; } function w($v) { $this->o->u = $v; } }
function t($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t(function() { $w = new stdClass; $w->a = new A; $r = &$w->a->o->u; $w->a->o->u = 5; var_dump($r); });
