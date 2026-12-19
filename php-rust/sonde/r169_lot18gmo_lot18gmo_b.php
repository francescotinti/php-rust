<?php
try { get_mangled_object_vars(5); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
