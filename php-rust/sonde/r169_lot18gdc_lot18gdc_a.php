<?php
define("L18_A", 1); const L18_B = "b"; $c = get_defined_constants(true); var_dump($c["user"], isset($c["Core"]["E_ALL"]), array_key_first($c), array_key_last($c)); $f = get_defined_constants(); var_dump($f["L18_A"], $f["PHP_EOL"] === PHP_EOL, $f["E_ERROR"], array_key_last($f), array_slice(array_keys($f), 0, 4), gettype(get_defined_constants(false)));
