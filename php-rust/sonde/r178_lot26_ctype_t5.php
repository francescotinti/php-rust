<?php
trait T { public const int|string C = 1; }
class C { use T;
 public const string|int C = 1; }
echo "ok";
