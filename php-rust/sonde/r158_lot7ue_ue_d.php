<?php
set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return false; }); trigger_error("unhandled", E_USER_ERROR); echo "end\n";
