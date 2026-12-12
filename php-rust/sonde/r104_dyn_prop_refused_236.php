<?php
class N { public $p; } $o = new N; $o->p = new N; $o->p->q = 1; $n = "r"; $o->p->$n = 2; $o->$n = 3; $o->$n = 4; var_dump($o);
