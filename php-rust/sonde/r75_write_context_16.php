<?php
function g(&$r) { $r = 5; } $a = []; g($a[]); var_dump($a);
echo "Done\n";
