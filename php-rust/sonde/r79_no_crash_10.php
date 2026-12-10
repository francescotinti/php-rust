<?php
$s = "abc"; $s[1e100] = "x"; var_dump($s); $s[-1e100] = "y"; var_dump($s); $s[1.9] = "z"; var_dump($s);
