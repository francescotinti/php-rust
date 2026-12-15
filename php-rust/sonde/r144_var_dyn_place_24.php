<?php
function t() { $n = "x"; $m = "y"; $x = null; var_dump(isset($$n) || isset($$m), isset($$n) ? 1 : 2, isset($$n, $$m)); $x = 1; var_dump(isset($$n) && !isset($$m), isset($$n, $$n)); } t();
