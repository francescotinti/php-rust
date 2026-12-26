<?php
const A = 1; const B = 'str'; const C = 1.5; const D = true; const E = null; const F = [1, 2]; define('G', 5);
foreach (['A','B','C','D','E','F','G','E_ALL','PHP_INT_SIZE','E_USER_DEPRECATED'] as $n) { echo new ReflectionConstant($n); }
const OBJ = new stdClass; try { echo new ReflectionConstant('OBJ'); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
