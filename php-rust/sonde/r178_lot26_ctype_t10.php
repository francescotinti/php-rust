<?php
trait T1 { public const Constant = 123; }
trait T2 { use T1;
 public const Constant = 456; }
class X { use T2; }
echo X::Constant;
