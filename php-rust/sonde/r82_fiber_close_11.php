<?php
function run() { $fs = []; for ($i = 0; $i < 3; $i++) { $fs[$i] = new Fiber(function () use ($i) { try { Fiber::suspend(); } finally { echo "f$i\n"; } }); $fs[$i]->start(); } $one = $fs[1]; unset($fs[1]); echo "held\n"; $one = null; echo "mid\n"; $fs = null; echo "done\n"; } run();
