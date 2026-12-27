<?php
$a = [1 => "x", 2 => ""]; var_dump(isset($a[STDIN]), empty($a[STDIN]), $a[STDIN] ?? "d", isset($a[STDOUT]), empty($a[STDOUT]), $a[STDERR] ?? "d"); $s = "abc"; var_dump(isset($s[STDIN]), empty($s[STDIN])); $n = null; var_dump(isset($n[STDIN]), $n[STDIN] ?? "d");
