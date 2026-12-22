<?php
$f = function(): mixed {}; try { $f(); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $g = fn(): mixed => 5; var_dump($g());
