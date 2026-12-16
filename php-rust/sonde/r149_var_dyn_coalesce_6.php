<?php
$k = "nope"; echo $$k["a"] ?? "d", "\n"; $arr = ["a" => 1]; $k = "arr"; echo $$k["a"] ?? "d", $$k["zz"] ?? "e", "\n";
