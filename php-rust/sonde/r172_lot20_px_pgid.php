<?php
var_dump(posix_getpgid(0) === posix_getpgrp(), posix_getpgid(posix_getpid()) === posix_getpgrp(), posix_getsid(0) > 0, posix_getpgid(999999), posix_get_last_error(), posix_strerror(posix_get_last_error()));
