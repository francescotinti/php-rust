<?php
try{call_user_func_array('strlen',array_slice(5,0,1));}catch(Error $e){echo $e->getMessage(),$e->getTraceAsString();}echo call_user_func_array('max',array_slice(['a'=>1,2,3],1,2));
