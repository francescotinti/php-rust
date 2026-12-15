<?php
function t() { $n = "x"; $m = "y"; $x = new stdClass; $$n->p = 1; $$n->q[] = 2; var_dump($x); unset($$n->p); var_dump(isset($$n->p), isset($$n->q)); } t();
