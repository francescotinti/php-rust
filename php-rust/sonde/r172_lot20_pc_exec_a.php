<?php
echo "pre\n"; pcntl_exec("/bin/echo", ["a", "b c", 3]);
