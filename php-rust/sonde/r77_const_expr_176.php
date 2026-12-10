<?php
abstract class Vs { public function __construct(protected array $opts = ["a" => self::DEF, "b" => [self::DEF, null]], private readonly \Closure|null $fn = null) {} const DEF = "d"; } echo "ok";
echo "Done\n";
