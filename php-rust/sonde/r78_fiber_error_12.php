<?php
class S { function __toString() { return Fiber::suspend("ts"); } } $f = new Fiber(function () { echo "got: " . new S, "\n"; }); var_dump($f->start()); $f->resume("back"); echo "end\n";
echo "Done\n";
