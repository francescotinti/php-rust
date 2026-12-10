<?php
class D { function __destruct() { echo "D gone\n"; } } $f = new Fiber(function () { $d = new D; try { Fiber::suspend(); } finally { echo "finally\n"; } }); $f->start(); echo "before\n"; unset($f); echo "after\n";
