<?php
$f = new Fiber(function () { try { array_map(function ($x) { Fiber::suspend($x); throw new RuntimeException("boom$x"); }, [1]); } catch (RuntimeException $e) { echo "caught ", $e->getMessage(), "\n"; } return "ok"; }); echo $f->start(), "\n"; $f->resume(); echo $f->getReturn(), "\n";
