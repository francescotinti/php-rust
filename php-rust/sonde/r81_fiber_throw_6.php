<?php
$f = new Fiber(function () { array_map(function ($x) { Fiber::suspend($x); }, [1]); }); $f->start(); try { $f->throw(new DomainException("through")); } catch (DomainException $e) { echo "main: ", $e->getMessage(), "\n"; } var_dump($f->isTerminated());
