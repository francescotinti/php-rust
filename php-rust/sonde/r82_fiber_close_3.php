<?php
$f = new Fiber(function () { try { array_map(fn($x) => Fiber::suspend($x), [1]); } finally { echo "finally\n"; } }); echo $f->start(), "\n"; echo "end\n";
