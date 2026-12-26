<?php
set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); echo "a"; exit(null);
