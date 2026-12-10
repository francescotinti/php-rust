<?php
$o = new readonly class { public function __construct(public int $x = 1) {} }; echo $o->x;
echo "Done\n";
