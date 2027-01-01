<?php
ini_set("log_errors","0");
set_error_handler(function ($code, $message) { throw new Exception($message); });
$x = new class extends DateTime {
    function getTimezone() {}
};
echo "unreached\n";
