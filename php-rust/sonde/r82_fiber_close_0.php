<?php
$f = new Fiber(function () { try { echo "fiber\n"; Fiber::suspend(); echo "no\n"; } finally { echo "finally\n"; } echo "no2\n"; }); $f->start(); unset($f); echo "done\n";
