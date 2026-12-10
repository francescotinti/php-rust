<?php
declare(strict_types=1); declare(ticks=1); class Vl { const int A = 1; final public const string B = "b"; public function __construct(public int $x = self::A, public string $y = self::B . "c") {} } echo (new Vl)->y;
echo "Done\n";
