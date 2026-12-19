<?php
try { call_user_func("assert", 0); } catch (AssertionError $e) { var_dump($e->getMessage()); } try { assert(1 > 2); } catch (AssertionError $e) { var_dump($e->getMessage()); }
