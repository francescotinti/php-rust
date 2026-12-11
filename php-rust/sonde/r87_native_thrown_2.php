<?php
function g(int $i) {} function f() { array_map("g", ["x"]); } try { f(); } catch (Error $e) { echo get_class($e), $e->getLine(), "\n", $e->getTraceAsString(), "\n"; }
