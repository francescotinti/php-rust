<?php
#[Attribute] class MA{} const CC=1; #[MA] const CC=2; var_dump(count((new ReflectionConstant("CC"))->getAttributes())); #[MA] const DD=1; const DD=2; var_dump(count((new ReflectionConstant("DD"))->getAttributes()));
