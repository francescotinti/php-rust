<?php
$f = function (#[SensitiveParameter] $s, $t) { throw new LogicException("x"); }; try { $f("pw", 2); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } $g = fn(#[SensitiveParameter] $s) => debug_backtrace()[0]["args"][0]::class; var_dump($g("q"));
