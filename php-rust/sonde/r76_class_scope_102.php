<?php
$f = function () { return [self::class, static::class, parent::class]; }; class U0 {} class U extends U0 {} echo implode(",", Closure::bind($f, null, U::class)());
echo "Done\n";
