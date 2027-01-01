<?php
ini_set("log_errors","0");
if (true) {
    class A implements Countable {
        function count($x): int { return 1; }
    }
}
echo "ok\n";
