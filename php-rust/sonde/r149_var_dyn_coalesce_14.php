<?php
function f() { $k = "u"; static $u; return $$k ?? "d"; } echo f(), "\n";
