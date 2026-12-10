<?php
function r() { static $a = []; return $a; } $x = &r(); echo "ok";
echo "Done\n";
