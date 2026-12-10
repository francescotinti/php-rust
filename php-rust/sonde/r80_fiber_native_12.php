<?php
function lvl($f, $n) { return $n ? lvl($f, $n - 1) : $f->resume($n); } $f = new Fiber(function () { $t = 0; for ($i = 0; $i < 4; $i++) { $t += Fiber::suspend($i); } return $t; }); $f->start(); lvl($f, 3); $f->resume(5); lvl($f, 1); $f->resume(7); echo $f->getReturn(), "\n"; echo (new Exception)->getTraceAsString(), "\n";
