<?php
$o = new class extends DateTime {
    function getTimezone() {}
};
echo "ok\n";
