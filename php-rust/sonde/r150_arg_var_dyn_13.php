<?php
function setv(&$p) { $p = 5; } $n = "o"; $o = new stdClass; setv($$n->p); var_dump($o->p);
