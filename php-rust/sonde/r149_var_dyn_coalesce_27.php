<?php
function f() { $k = "_SERVER"; return is_array($$k ?? null) ? "arr" : "none"; } echo f(), "\n"; $k = "_SERVER"; echo is_array($$k ?? null) ? "arr" : "none", "\n";
