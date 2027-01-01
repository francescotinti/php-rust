<?php
ini_set("log_errors","0");
class A extends ArrayObject {
    protected function count(): int { return 1; }
}
echo "ok\n";
