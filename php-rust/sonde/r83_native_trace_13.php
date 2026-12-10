<?php
function f() { return array_map(fn($x) => debug_backtrace(), [1]); } $t = f()[0]; echo count($t), " ", $t[0]["function"], " ", isset($t[0]["file"]) ? "file" : "nofile", " ", $t[1]["function"], " ", $t[1]["line"], " ", count($t[1]["args"]), " ", $t[2]["function"], "\n";
