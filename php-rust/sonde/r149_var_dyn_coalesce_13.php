<?php
function f($v) { return $v; } $k = "nope"; echo f($$k ?? "d"), "\n";
