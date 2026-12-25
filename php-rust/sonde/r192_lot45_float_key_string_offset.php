<?php
$s = "hello"; $f = 1.5; $big = 1e30; var_dump(isset($s[$f]), isset($s[1.0]), $s[$f] ?? 'D', isset($s[$big]));
