<?php
$f = new Fiber(function () { return 1; }); $f->start(); try { $f->throw(new Exception("x")); } catch (FiberError $e) { echo $e->getMessage(), "\n"; }
