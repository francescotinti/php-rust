<?php
try { (function () { $f = new Fiber(function () { try { Fiber::suspend(); } finally { Fiber::suspend(); } }); $f->start(); })(); } catch (FiberError $e) { echo $e->getMessage(), "\n"; } echo "done\n";
