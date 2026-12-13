<?php
$f = function() { var_dump(isset($this)); }; $f(); $g = static fn() => isset($this); var_dump($g());
