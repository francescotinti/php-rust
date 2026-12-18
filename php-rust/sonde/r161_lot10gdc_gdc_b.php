<?php
interface I1 {} class_alias("I1", "I2"); class K {} class_alias("K", "K2"); print_r(array_slice(get_declared_interfaces(), -2)); print_r(array_slice(get_declared_classes(), -2)); var_dump(in_array("I2", get_declared_classes()), in_array("K2", get_declared_interfaces()));
