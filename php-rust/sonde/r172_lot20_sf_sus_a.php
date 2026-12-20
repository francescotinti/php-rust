<?php
try { Fiber::suspend(1); } catch (FiberError $e) { echo $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; var_dump($e->getTrace()[0]["type"], $e->getTrace()[0]["class"], $e->getTrace()[0]["args"]); }
