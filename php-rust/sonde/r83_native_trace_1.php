<?php
function inner() { Fiber::suspend(1); throw new Exception("x"); } $f = new Fiber(function ($a) { inner(); }); $f->start(5); try { $f->resume(7); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
