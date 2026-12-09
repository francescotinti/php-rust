<?php
namespace App; #[\Attribute] class Override {} class C { #[Override] function zz() {} } echo "user attr ok\n";
