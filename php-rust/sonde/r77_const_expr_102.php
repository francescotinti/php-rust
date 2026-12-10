<?php
function f($a = (object) ["x" => 1]) { return $a->x; } echo f();
echo "Done\n";
