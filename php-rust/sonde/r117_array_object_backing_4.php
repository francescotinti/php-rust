<?php
set_error_handler(function ($n, $s) { echo "H: $n $s\n"; return true; }); $a = new ArrayObject(new stdClass); var_dump($a instanceof ArrayObject); set_error_handler(function ($n, $s) { throw new ErrorException($s); }); try { new ArrayObject(new stdClass); } catch (ErrorException $e) { echo "E: ", $e->getMessage(), "\n"; }
