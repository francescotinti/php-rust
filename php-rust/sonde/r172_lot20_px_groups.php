<?php
$g = posix_getgroups(); var_dump(is_array($g), array_is_list($g), in_array(posix_getgid(), $g), is_int($g[0]));
