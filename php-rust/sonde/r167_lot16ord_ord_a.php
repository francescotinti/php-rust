<?php
set_error_handler(function($n, $s){ echo "[$n] $s\n"; return true; }); var_dump(ord("")); var_dump(ord("a"));
