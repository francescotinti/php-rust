<?php
trait T1 { function func() {} }
trait T2 { abstract function func(); }
class Bar { use T1, T2 { func as f1; } }
echo "ok";
