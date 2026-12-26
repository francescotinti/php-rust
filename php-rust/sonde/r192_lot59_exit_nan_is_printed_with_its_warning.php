<?php
set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); $n = NAN; echo "a"; exit($n);
