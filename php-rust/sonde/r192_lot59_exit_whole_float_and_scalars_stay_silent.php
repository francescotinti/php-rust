<?php
set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); register_shutdown_function(function () { echo "end\n"; }); try { exit([]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } echo "a"; exit(3.0);
