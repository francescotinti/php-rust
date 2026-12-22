<?php
namespace N;
trait T1 { function foo() {} }
trait T2 { function foo() {} }
class C { use T1 {
 T2::foo insteadof T1; } }
