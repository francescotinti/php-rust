<?php
ini_set("log_errors","0");
try {
    eval('class A implements Countable { function count($x): int { return 1; } }');
} catch (Error $e) {
    echo get_class($e), "\n";
}
echo "after\n";
