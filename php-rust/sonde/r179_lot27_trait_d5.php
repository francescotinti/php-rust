<?php
trait T1 { function func() {} }
trait T2 { function func() {} }
class Bar { function func() {}
 use T1 { func as f1; }
 use T2 { func as f2; } }
