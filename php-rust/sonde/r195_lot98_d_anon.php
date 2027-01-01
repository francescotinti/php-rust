<?php
$o = new class implements Countable {
    function count() { return 1; }
};
echo "ok\n";
