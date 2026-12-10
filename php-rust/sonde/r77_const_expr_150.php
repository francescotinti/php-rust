<?php
function f() { static $a = g(); static $b = new stdClass; } echo "ok";
echo "Done\n";
