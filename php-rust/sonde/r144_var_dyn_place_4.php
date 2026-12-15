<?php
function t() { $n = "x"; $m = "y"; $$n[] = 3; $$n[] = 4; var_dump($x); } t();
