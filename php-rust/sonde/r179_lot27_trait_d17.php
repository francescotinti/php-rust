<?php
trait T1 { function a() {} }
trait T2 { function a() {} }
class C { use T1 { T1::a as b; }
 use T2 { T2::a insteadof T1; } }
echo "ok";
