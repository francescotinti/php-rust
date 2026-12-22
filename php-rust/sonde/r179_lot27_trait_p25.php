<?php
trait T { public readonly int $prop; }
readonly class C { use T; }
echo "ok";
