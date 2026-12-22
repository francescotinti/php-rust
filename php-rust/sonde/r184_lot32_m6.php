<?php
function f(): mixed { if (func_num_args()) { return 1; } } try { var_dump(f(1)); f(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
