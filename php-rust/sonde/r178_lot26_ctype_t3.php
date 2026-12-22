<?php
trait T { public const array C = []; }
class C { use T;
 public const array C = []; }
echo "ok";
