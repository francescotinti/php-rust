<?php
try { eval("function f( {"); } catch (Error $e) { echo get_class($e), "|", $e->getMessage(), "|", $e->getLine(); }
