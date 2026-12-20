<?php
function f() { Fiber::suspend(); } try { f(); } catch (FiberError $e) { echo $e->getTraceAsString(), "\n"; }
