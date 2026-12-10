<?php
try { assert(0 && function() { static $a = [1, 2], $b; global $x; echo "a$b", 1 + 2; return $a ?: null; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
