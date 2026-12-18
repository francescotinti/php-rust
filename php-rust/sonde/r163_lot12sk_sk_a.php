<?php
function g(){ yield null => 0; } try { var_dump([...g()]); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } function h(){ yield 1.5 => 0; } try { var_dump([...h()]); } catch (Error $e) { echo $e->getMessage(), "\n"; } function k(){ yield "a" => 1; yield 5 => 2; yield "7" => 3; } var_dump([...k()]);
