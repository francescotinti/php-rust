<?php
function f(): mixed { try { return 1; } finally { echo "fin\n"; } } var_dump(f()); function g(): mixed { throw new Exception("x"); } try { g(); } catch (Exception $e) { echo "ok\n"; }
