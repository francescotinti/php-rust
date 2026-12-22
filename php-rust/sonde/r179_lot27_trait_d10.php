<?php
trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1, T2 {
 T1::foo insteadof T2;
 T2::foo as bar; } }
(new C)->bar(); echo "ok";
