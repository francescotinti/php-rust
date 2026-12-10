<?php
$f = new Fiber(function () { try { Fiber::suspend(1); } catch (Exception $e) { echo get_class($e->getPrevious() ?? $e), " line ", $e->getLine(), "\n"; throw new RuntimeException("second", 0, $e); } }); $f->start(); try { $f->throw(new Exception("first")); } catch (RuntimeException $e) { echo $e->getMessage(), " <- ", $e->getPrevious()->getMessage(), "\n"; }
