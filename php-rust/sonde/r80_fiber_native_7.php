<?php
function a($f) { return b($f); } function b($f) { return c($f); } function c($f) { return $f->start(); } $f = new Fiber(function () { $o = []; foreach ((function () { yield Fiber::suspend(1); yield Fiber::suspend(2); })() as $v) { $o[] = $v; } return $o; }); echo a($f), "\n"; echo $f->resume("x"), "\n"; $f->resume("y"); echo implode(",", $f->getReturn()), "\n";
