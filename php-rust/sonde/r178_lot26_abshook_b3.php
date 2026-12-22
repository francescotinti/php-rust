<?php
interface I { public int $prop { get; } }
class C implements I { public readonly int $prop; }
echo "ok";
