<?php
var_dump(posix_initgroups("", 0), @posix_initgroups("no_such_user_xyz", 12345));
