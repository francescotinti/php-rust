<?php
try { throw null; } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }
