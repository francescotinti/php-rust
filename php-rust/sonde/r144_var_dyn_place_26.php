<?php
function t() { $n = "x"; $m = "y"; $x = "abc"; var_dump(isset($$n[1]), isset($$n[9]), empty($$n[0])); $$n[0] = "z"; var_dump($x); } t();
