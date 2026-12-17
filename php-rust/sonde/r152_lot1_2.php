<?php
set_error_handler(function ($n, $s) { echo "H: $s\n"; }); foreach (["null","int","bool","string","array","float"] as $t) { $nan = fdiv(0, 0); settype($nan, $t); var_dump($nan); }
