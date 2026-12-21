<?php
set_error_handler(function($n, $m) { echo "H:$n:$m\n"; return true; }); #[\Deprecated] const DC = 42; var_dump(constant("DC"));
