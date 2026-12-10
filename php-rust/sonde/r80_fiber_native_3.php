<?php
$f = new Fiber(function () { return call_user_func(function () { return call_user_func_array(function ($a) { return Fiber::suspend($a) + 1; }, [10]); }); }); echo $f->start(), "\n"; $f->resume(41); echo $f->getReturn(), "\n";
