<?php
$f = new Fiber(function () { trigger_error("in fiber", E_USER_ERROR); }); try { $f->start(); } catch (Throwable $e) { echo "caught\n"; } echo "end\n";
