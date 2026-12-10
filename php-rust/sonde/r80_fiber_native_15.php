<?php
declare(strict_types=1); function typed(int $x) { return $x; } $f=new Fiber(function(){ return array_map(function($v){ return Fiber::suspend($v); }, ["1"]); }); $f->start(); try { echo typed("5"), "\n"; } catch (TypeError $e) { echo "TypeError\n"; } $f->resume("r"); echo implode(",", $f->getReturn()), "\n";
