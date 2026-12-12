<?php
try { throw "s"; } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }
