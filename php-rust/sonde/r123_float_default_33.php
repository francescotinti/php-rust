<?php
class C { public float $p = 1 { get => $this->p * 2; } public float $q = 4 { set(float $v) { $this->q = $v; } } } $o = new C; var_dump($o->p, $o->q);
