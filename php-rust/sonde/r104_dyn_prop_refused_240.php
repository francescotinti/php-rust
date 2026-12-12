<?php
class N {} $o = new N; $arr = ["x" => 1, "y" => 2]; foreach ($arr as $k => $v) { $o->$k = $v; } var_dump($o);
