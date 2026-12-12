<?php
try { $r = new WeakReference; } catch (Error $e) { echo $e->getMessage(), "|", $e->getLine(), "\n"; } $o = new stdClass; $w = WeakReference::create($o); try { $w->__construct(); } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }
