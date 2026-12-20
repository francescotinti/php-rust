<?php
var_dump(pcntl_getpriority(), pcntl_getpriority(null), pcntl_getpriority(posix_getpid(), PRIO_PROCESS), pcntl_getpriority(0, PRIO_PGRP), pcntl_getpriority(posix_getuid(), PRIO_USER));
