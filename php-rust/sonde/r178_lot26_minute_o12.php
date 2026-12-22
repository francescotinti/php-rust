<?php
trait T {
 #[Override]
 public static $s; }
class C { use T; }
echo "ok";
