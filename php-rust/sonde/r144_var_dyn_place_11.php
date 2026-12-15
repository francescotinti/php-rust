<?php
function t() { $n = "x"; $m = "y"; $$m++; var_dump($y); $$n--; var_dump($x); } t();
