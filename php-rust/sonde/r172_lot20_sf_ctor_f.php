<?php
$r = new ReflectionMethod("Fiber", "__construct"); var_dump($r->getNumberOfParameters()); $f = (new ReflectionClass("Fiber"))->newInstance(function () { echo "x\n"; }); $f->start(); try { (new ReflectionClass("Fiber"))->newInstance("zzz"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
