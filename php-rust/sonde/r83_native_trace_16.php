<?php
$f = new Fiber(function () { array_map(function ($x) { Fiber::suspend(); echo (new Exception)->getTraceAsString(), "\n"; }, [1]); }); $f->start(); echo (new Exception)->getTraceAsString(), "\n"; $f->resume();
