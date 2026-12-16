<?php
$k = "arr"; $arr = ["a" => ["b" => null]]; echo $$k["a"]["b"] ?? "d", $$k["a"]["c"]["x"] ?? "e", "\n";
