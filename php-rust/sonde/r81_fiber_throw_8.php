<?php
$f = new Fiber(function () { Fiber::suspend(); }); $f->start(); try { $f->throw(1); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { $f->throw(); } catch (ArgumentCountError $e) { echo $e->getMessage(), "\n"; } var_dump($f->isSuspended());
