<?php
set_error_handler(function($n, $m) { echo "[E$n:$m]"; return true; }); declare(encoding="utf-8"); echo "x";
