<?php
set_error_handler(function($n,$s){ echo "H:$s"; });
try { eval("1 2;"); } catch (ParseError $e) { echo "caught"; } finally { echo " fin"; }
