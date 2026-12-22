<?php
interface I { public string $prop { set; } }
class C implements I {
 public string|int $prop { set => (string)$value; } }
echo "ok";
