<?php
$f = new Fiber(function () { try { Fiber::suspend(); } finally { return "swallowed"; } }); $f->start(); unset($f); echo "done\n";
