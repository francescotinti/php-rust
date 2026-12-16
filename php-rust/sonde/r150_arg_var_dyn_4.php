<?php
function setv(&$p) { $p = 5; } function g() { $n = "fresh"; setv($$n); return $fresh; } var_dump(g());
