<?php
function t() { $f = new Fiber(function () { try { Fiber::suspend(); } finally { echo "fin\n"; } }); $f->start(); throw new Exception('mine'); }
t();
