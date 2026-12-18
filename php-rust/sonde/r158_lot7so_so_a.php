<?php
$s = ""; var_dump($s[-1] = "a"); $s = "abc"; var_dump($s[-5] = "x"); var_dump($s); function f() { $s = "ab"; return $s[-9] = "q"; } var_dump(f());
