<?php
try { assert(0 && function() { $a = fn($x) => $x + 1; $b = function() use ($a) { return $a(1); }; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
