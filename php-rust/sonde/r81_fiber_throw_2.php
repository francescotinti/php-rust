<?php
$f = new Fiber(function () { try { Fiber::suspend(1); } finally { echo "finally\n"; } }); $f->start(); try { $f->throw(new LogicException("l")); } catch (LogicException $e) { echo "main\n"; }
