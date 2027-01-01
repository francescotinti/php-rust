<?php
ini_set("log_errors","0");
class A extends ArrayObject {
    function append(&$v): void {}
}
echo "ok\n";
