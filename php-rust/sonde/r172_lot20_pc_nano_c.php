<?php
try { var_dump(time_nanosleep("x", 1)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { var_dump(time_nanosleep(1)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(function_exists("time_nanosleep"));
