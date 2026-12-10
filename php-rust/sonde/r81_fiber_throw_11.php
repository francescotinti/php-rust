<?php
$f = new Fiber(function () { $x = @Fiber::suspend(1); }); $f->start(); try { $f->throw(new Error("e")); } catch (Error $e) { echo "err ", $e->getMessage(), "\n"; } echo $undefined ?? "warn-state-ok", "\n"; echo @$u2, "after\n";
