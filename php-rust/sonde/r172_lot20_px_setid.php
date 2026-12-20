<?php
var_dump(posix_setuid(posix_getuid()), posix_setgid(posix_getgid()), posix_seteuid(posix_geteuid()), posix_setegid(posix_getegid())); var_dump(@posix_setuid(0), posix_get_last_error(), posix_errno(), posix_strerror(posix_errno()));
