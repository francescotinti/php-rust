<?php
function free() { return function () { return self::class; }; } class W {} echo Closure::bind(free(), null, W::class)();
echo "Done\n";
