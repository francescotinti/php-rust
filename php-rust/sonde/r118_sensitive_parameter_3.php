<?php
function v(#[SensitiveParameter] ...$all) { return (new Exception)->getTraceAsString(); } echo v(1, "two", [3]), "\n"; function n($a, #[SensitiveParameter] $b = "dflt", $c = 3) { debug_print_backtrace(); return debug_backtrace()[0]["args"]; } var_dump(count(n(1))); var_dump(n(1, c: 5)); $r = n(b: "sec", a: 0, c: 1); var_dump($r[1] instanceof SensitiveParameterValue);
