<?php
function f() { $k = "nope"; return $$k ?? "d"; } echo f(), "\n";
