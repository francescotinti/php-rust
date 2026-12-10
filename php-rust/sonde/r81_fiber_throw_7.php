<?php
$f = new Fiber(function () {}); try { $f->throw(new Exception("x")); } catch (FiberError $e) { echo $e->getMessage(), "\n"; }
