<?php
function f() { static $n = 0; return ++$n; } $o = new stdClass; unset($o); echo f(), f(), "\n";
