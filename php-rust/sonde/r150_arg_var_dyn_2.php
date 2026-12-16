<?php
function f() { $n = "arr"; $arr = [3, 1, 2]; sort($$n); return implode(",", $arr); } echo f(), "\n";
