<?php
try { var_dump(unserialize('O:9:"Generator":0:{}')); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { var_dump(unserialize('O:7:"Closure":0:{}')); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
