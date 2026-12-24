<?php
namespace N; const X=1; \define("Y",2); var_dump(\defined("\\N\\X"), \defined("\\Y"), \defined("\\PHP_VERSION"), \defined("\\nope"), \defined("\\\\Y"));
