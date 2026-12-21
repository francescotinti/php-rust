<?php
$GLOBALS["x"] = 1; unset($GLOBALS["x"]); $GLOBALS["y"][] = 2; $a = $GLOBALS; foreach ($GLOBALS as $k => $v) {} echo isset($GLOBALS["y"]) ? "ok" : "no";
