<?php
$c = static fn() => 1; $c = function() { throw new Exception("x"); }; $b = Closure::bind($c, new stdClass, null); try { $b(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } $d = function() { return debug_backtrace()[0]["class"] ?? "none"; }; echo Closure::bind($d, new stdClass, null)(), "\n"; echo $d(), "\n";
