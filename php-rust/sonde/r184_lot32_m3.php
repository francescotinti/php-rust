<?php
function &r(): mixed { static $a = 1; return $a; } $x = &r(); var_dump($x);
