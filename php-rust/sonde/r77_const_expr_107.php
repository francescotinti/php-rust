<?php
function f($a = static function () { return 5; }) { return $a(); } echo f();
echo "Done\n";
