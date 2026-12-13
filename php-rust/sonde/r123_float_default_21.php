<?php
class C { public float $p = 1; } var_dump((array)new C, (new C) == (new C)); $c = clone new C; var_dump($c->p);
