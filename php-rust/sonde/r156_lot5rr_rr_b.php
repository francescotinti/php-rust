<?php
function val() { return 5; } function &bar() { return val(); } $a =& bar(); var_dump($a); $b = bar(); var_dump($b);
