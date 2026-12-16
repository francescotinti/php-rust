<?php
function cat($a, $b) { return "x"; } function c() { $n = "u"; return cat($$n, "5" . $$n); } c(); echo "|"; function c2() { $n = "u"; cat($$n, 1); return $$n; } var_dump(c2()); function c3() { $n = "u"; $$n ??= null; return [$$n, isset($$n)]; } var_dump(c3());
