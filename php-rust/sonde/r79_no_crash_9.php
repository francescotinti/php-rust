<?php
class E { function __destruct() { global $n; $n++; echo "n=$n\n"; if ($n < 3) { $GLOBALS["keep$n"] = new E; } } } $n = 0; $e = new E;
