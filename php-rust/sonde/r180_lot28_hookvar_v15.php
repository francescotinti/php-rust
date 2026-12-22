<?php
trait T { public int $a = 1; }
interface I { public int $a { get; } }
class B implements I { use T; }
echo "ok";
