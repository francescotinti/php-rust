<?php
function f() { foreach (["w", "e", "r", "t", "y"] as $n) { $$n = $n; } foreach (get_defined_vars() as $k => $v) { echo $k, "=", is_scalar($v) ? $v : "?", " "; } } f();
