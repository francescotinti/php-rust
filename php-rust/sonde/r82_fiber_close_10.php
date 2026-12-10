<?php
register_shutdown_function(function () { echo "shutdown\n"; }); $f = new Fiber(function () { try { Fiber::suspend(); } finally { echo "finally\n"; } }); $f->start(); echo "end\n";
