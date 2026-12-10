<?php
function g() { try { yield Fiber::suspend(1); } finally { echo "gen finally\n"; } } $f = new Fiber(function () { try { foreach (g() as $v) {} } finally { echo "fiber finally\n"; } }); $f->start(); unset($f); echo "done\n";
