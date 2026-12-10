<?php
$f = new Fiber(function () { try { Fiber::suspend(); } catch (Throwable $e) { echo "no\n"; } finally { echo "fin\n"; } }); $f->start(); $f = 1; echo "done\n"; exit(3);
