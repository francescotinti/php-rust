<?php
class a {} class_alias("a", "b"); class c {} enum e1 {} print_r(array_slice(get_declared_classes(), -4));
