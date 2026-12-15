<?php
function t() { $n = "x"; $m = "y"; try { $$n->p = 1; } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump($x); } t();
