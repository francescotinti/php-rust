<?php
function n() { echo "n "; return "nope"; } echo ${n()} ?? "d", "\n";
