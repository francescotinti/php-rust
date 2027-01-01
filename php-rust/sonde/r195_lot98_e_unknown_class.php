<?php
ini_set("log_errors","0");
class Test extends SplObjectStorage {
    function valid() {}
    function current(): Unknown {}
}
echo "ok\n";
