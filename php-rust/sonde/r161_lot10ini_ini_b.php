<?php
var_dump(ini_set("nope.nope", "1"), ini_set("arg_separator.input", "&amp;"), ini_get("arg_separator.input"), ini_set("arg_separator.output", "+"), ini_get("arg_separator.output"));
