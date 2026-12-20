<?php
$t = posix_times(); var_dump(array_keys($t), array_map("is_int", $t));
