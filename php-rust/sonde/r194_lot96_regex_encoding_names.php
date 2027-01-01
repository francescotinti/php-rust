<?php
foreach(["utf8","EUC-JP","SJIS","UTF-16be","us-ascii","iso-8859-11","","nope"] as $n){ try{ var_dump(mb_regex_encoding($n),mb_regex_encoding()); }catch(ValueError $e){ echo $e->getMessage(),"\n"; } }
