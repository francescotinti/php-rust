<?php
function t() { $n = "x"; $m = "y"; $$n["k"] ??= 5; $$n["k"] ??= 6; var_dump($x); } t();
