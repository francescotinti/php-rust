<?php
var_dump(posix_isatty("x")); var_dump(posix_ttyname("x")); var_dump(posix_isatty([])); var_dump(posix_isatty(1.0), posix_isatty("3"), posix_isatty(true), posix_isatty(null));
