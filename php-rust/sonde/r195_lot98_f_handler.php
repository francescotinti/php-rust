<?php
set_error_handler(function ($n, $s) { echo "H:$n:$s\n"; });
$o = (object)["a" => 1]; var_dump(reset($o), key($o));
