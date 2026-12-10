<?php
function deeper($f, $n) { return $n ? deeper($f, $n - 1) : $f->resume("deep"); } function st($f) { return $f->start(); } $f = new Fiber(function () { $r = array_map(fn($x) => Fiber::suspend($x), [1, 2, 3]); return $r; }); echo st($f), "\n"; echo deeper($f, 5), "\n"; echo $f->resume("top"), "\n"; deeper($f, 2); echo implode(",", $f->getReturn()), "\n";
