<?php
class S extends SplObjectStorage {
    function getHash(object $o): string { return spl_object_hash($o); }
}
$s = new S; $s[new stdClass] = 1; echo count($s), "\n";
