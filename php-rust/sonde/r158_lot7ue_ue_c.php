<?php
set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); trigger_error("handled", E_USER_ERROR); echo "end\n";
