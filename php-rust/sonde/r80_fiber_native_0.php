<?php
function g() { $x = Fiber::suspend("in-gen"); yield $x; yield Fiber::suspend("again"); } $f = new Fiber(function () { foreach (g() as $v) { echo "got $v\n"; } return "done"; }); echo $f->start(), "\n"; echo $f->resume("A"), "\n"; $f->resume("B"); echo $f->getReturn(), "\n";
