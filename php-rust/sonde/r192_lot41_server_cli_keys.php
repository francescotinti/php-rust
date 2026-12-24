<?php
var_dump(is_int($_SERVER['REQUEST_TIME']), is_float($_SERVER['REQUEST_TIME_FLOAT']), abs($_SERVER['REQUEST_TIME'] - time()) < 5, $_SERVER['DOCUMENT_ROOT'], $_SERVER['PATH_TRANSLATED'] === $_SERVER['SCRIPT_FILENAME'], array_slice(array_keys($_SERVER), -9));
