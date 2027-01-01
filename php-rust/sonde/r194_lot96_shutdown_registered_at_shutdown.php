<?php
register_shutdown_function(function(){ echo "1\n"; register_shutdown_function(function(){ echo "3\n"; register_shutdown_function(fn()=>print("4\n")); }); }); register_shutdown_function(function(){ echo "2\n"; register_shutdown_function(fn()=>print("5\n")); });
