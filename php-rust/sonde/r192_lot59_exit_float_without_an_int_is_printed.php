<?php
set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); $n = INF; echo "a"; exit($n);
