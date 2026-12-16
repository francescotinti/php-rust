<?php
function mk() { return function () { static $o; $o ??= new stdClass; return spl_object_id($o); }; } $a = mk(); $x = $a(); unset($a); $b = mk(); $y = $b(); var_dump($x === $y);
