<?php
abstract class A { protected abstract $prop { get; set; } }
class B extends A { public private(set) int $prop; }
echo "ok";
