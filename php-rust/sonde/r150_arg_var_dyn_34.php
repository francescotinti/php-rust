<?php
function rd($p) { return $p; } function c() { $n = "u"; rd($$n); $$n = 4; rd($$n); return [$u, array_keys(get_defined_vars())]; } var_dump(c());
