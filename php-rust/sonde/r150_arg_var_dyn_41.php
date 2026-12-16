<?php
function nm() { echo "nm "; return "v"; } function pk() { echo "pk "; return function (&$p) { $p = 3; }; } pk()(${nm()}); echo $v, "\n";
