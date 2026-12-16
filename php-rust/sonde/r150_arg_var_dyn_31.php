<?php
$arr = [3, 1]; $n = "arr"; $f = function () use (&$arr) { $n = "arr"; sort($$n); }; $f(); echo implode(",", $arr), "\n";
