<?php
set_error_handler(function ($n, $s) { echo $n === E_DEPRECATED ? "DEP\n" : "WARN\n"; return true; }); var_dump(unserialize('a:2:{i:0;S:1:"x";i:1;X}')); var_dump(unserialize('S:1:"x"')); var_dump(unserialize('S:3:"\\61b";'));
