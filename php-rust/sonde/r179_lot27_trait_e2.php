<?php
trait X { public const Other = 1; }
enum D { use X;
 case Up; }
echo D::Other;
