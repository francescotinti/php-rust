<?php
function f() { $k = "GLOBALS"; return ($$k)["zz"] ?? "d"; } echo f(), "\n";
