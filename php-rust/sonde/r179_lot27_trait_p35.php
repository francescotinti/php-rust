<?php
trait T { private int $x = 0; }
final class C { use T;
 private int $x = 0; function __construct() { echo $this->x; } }
new C;
