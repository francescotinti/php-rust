<?php
$f = new Fiber(function () { try { Fiber::suspend(1); } catch (Exception $e) { echo "caught ", $e->getMessage(), "\n"; return "r"; } }); $f->start(); $f->throw(new Exception("x")); var_dump($f->isTerminated(), $f->getReturn());
