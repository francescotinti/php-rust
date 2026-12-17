<?php
try { var_dump(func_get_args()); } catch (\Error $e) { echo $e->getMessage(), "\n"; } try { var_dump(func_num_args()); } catch (\Error $e) { echo $e->getMessage(), "\n"; } try { var_dump(func_get_arg(0)); } catch (\Error $e) { echo $e->getMessage(), "\n"; }
