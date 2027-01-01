<?php
ini_set("log_errors","0");
$o = new class implements Countable {
    function count(int $x): int { return 1; }
};
echo "ok\n";
