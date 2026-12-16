<?php
function mk() { return static function () { static $n = []; $n[] = 1; return count($n); }; } $a = mk(); $a(); $a(); $a = null; $b = mk(); echo $b(), "\n";
