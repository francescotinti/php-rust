<?php
$f = new Fiber(function () { throw new Exception("x"); }); try { $f->start(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
