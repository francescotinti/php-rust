<?php
trait T { public ?int $a = null; }
class C { use T;
 public int|null $a = null; }
echo "ok";
