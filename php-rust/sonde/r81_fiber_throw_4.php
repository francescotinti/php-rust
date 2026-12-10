<?php
$f = new Fiber(function () { try { array_map(function ($x) { Fiber::suspend($x); echo "no\n"; }, [1, 2]); } catch (Exception $e) { echo "caught in fiber: ", $e->getMessage(), "\n"; } return "done"; }); $f->start(); $f->throw(new Exception("deep")); echo $f->getReturn(), "\n";
