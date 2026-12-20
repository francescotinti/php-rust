<?php
$t = fopen("php://temp", "r+"); var_dump(posix_isatty($t)); var_dump(posix_fpathconf($t, POSIX_PC_PATH_MAX));
