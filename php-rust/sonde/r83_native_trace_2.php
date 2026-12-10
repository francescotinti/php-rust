<?php
$f = new Fiber(function () { debug_print_backtrace(); var_dump(count(debug_backtrace())); }); function go($f) { $f->start(); } go($f);
