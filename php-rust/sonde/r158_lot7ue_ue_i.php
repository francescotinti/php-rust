<?php
ini_set("display_errors", "0"); set_exception_handler(function ($e) { echo "exh\n"; }); trigger_error("x", E_USER_ERROR); echo "end\n";
