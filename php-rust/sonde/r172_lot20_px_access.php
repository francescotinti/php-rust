<?php
var_dump(posix_access("/etc/hosts"), posix_access("/etc/hosts", POSIX_R_OK), posix_access("/etc/hosts", POSIX_W_OK), posix_get_last_error(), posix_access("/nope/x", POSIX_F_OK), posix_get_last_error(), posix_access("", POSIX_F_OK), posix_access("/bin/ls", POSIX_X_OK | POSIX_R_OK));
