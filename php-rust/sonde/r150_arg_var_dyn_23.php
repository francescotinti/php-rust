<?php
function rd($p) { return $p; } function g() { $n = "nope"; return rd($$n); } var_dump(g()); var_dump(isset($nope));
