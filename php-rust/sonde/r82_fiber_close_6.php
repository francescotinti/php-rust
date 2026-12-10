<?php
try { (function () { $f = new Fiber(function () { try { Fiber::suspend(); } finally { throw new Exception("from finally"); } }); $f->start(); })(); } catch (Exception $e) { echo $e->getMessage(), " prev=", var_export($e->getPrevious(), true), "\n"; } echo "done\n";
