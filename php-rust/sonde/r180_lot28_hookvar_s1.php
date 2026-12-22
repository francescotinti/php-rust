<?php
interface I { public string|int $prop { set; } }
class C implements I {
 public string $prop { set => $value; } }
