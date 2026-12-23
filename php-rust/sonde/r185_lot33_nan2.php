<?php
class T { public float|string $p; public $u; public float $f; } $o = new T; $o->p = NAN; $o->p .= "1"; var_dump($o->p); $o->u = NAN; $o->u .= "1"; var_dump($o->u); $a = [NAN]; $a[0] .= "x"; var_dump($a); try { $o->f = NAN; $o->f .= "1"; var_dump($o->f); } catch (TypeError $e) { echo $e->getMessage(); }
