<?php
foreach (["1K", "2M", "1G", " 5 ", "0x1A", "0b11", "0o17", "017", "-1", "-0x0B", "0xbeef", "1 k", "+7", "0", "0k", ""] as $q) { echo ini_parse_quantity($q), "\n"; }
