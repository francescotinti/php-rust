<?php
class C { public float $p = 1; } $o = new C; $o->p = 2; var_dump($o->p); unset($o->p); $o->p = 3; var_dump($o);
