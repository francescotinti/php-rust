<?php
$f = new Fiber(function () { try { Fiber::suspend(1); } finally { echo "finally\n"; } }); $f->start(); echo "end\n";
