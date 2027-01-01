<?php
ini_set("log_errors","0");
class A extends Exception {
    function getMessage(): string { return ""; }
}
echo "ok\n";
