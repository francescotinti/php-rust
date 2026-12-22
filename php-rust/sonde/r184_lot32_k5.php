<?php
$g = (function(){ yield "a"=>1; yield "b"=>2; })(); foreach ($g as $v) echo $v; $o = new ArrayObject([1,2]); foreach ($o as $v) echo $v; $s = new SplObjectStorage; $s[new stdClass]=1; foreach ($s as $v) echo get_class($v);
