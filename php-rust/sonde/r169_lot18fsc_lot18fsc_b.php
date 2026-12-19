<?php
try { forward_static_call("strlen", "a"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } var_dump(forward_static_call_array("strlen", ["ab"])); class C { static function m() { try { forward_static_call("nofn"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } } C::m();
