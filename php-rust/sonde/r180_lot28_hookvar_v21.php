<?php
class Test {
 public int $prop {
 set(int|string $v) { $this->prop = (int)$v; } } }
echo "ok";
