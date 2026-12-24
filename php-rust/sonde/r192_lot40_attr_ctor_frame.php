<?php
#[Deprecated(1)] function f(){} try { f(); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n",$e->getTraceAsString(); }
