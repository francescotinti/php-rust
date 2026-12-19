<?php
class A { function m() {} } foreach ([["Nope", "x"], "Nope::m", [new A, 5], ["A", "m2"], [new A, "m"]] as $i => $v) { try { $c = $v(...); echo "$i ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
