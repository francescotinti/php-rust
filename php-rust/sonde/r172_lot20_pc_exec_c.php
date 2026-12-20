<?php
var_dump(pcntl_exec("/nonexistent/x")); var_dump(pcntl_get_last_error());
