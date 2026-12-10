<?php
function f($a = new stdClass) { return $a; } echo get_class(f());
echo "Done\n";
