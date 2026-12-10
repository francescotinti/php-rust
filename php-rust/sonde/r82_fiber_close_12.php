<?php
$f = new Fiber(function () { try { Fiber::suspend(); } finally { echo Fiber::getCurrent() === null ? "null" : "cur", "\n"; } }); $f->start(); function drop(&$f) { $f = null; } drop($f); echo "done\n";
