<?php
$c = function (): never { }; try { $c(); } catch (TypeError $e) { echo "TypeError\n"; } function g(): never { exit("bye\n"); } g();
