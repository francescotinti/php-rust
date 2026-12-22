<?php
trait T { public int $a; }
class C { use T;
 public int $a = 0; }
