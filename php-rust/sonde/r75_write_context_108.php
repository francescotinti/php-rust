<?php
function &r2() { static $a = [1]; return $a; } r2()[0] = 5; $y = &r2()[0]; foreach ([9] as r2()[1]) {} echo count(r2());
echo "Done\n";
