<?php
trait T1 { function func() {} }
trait T2 { function func() {} }
class Bar { use T1, T2 { T1::func insteadof T2; func as f1; } }
echo "ok";
