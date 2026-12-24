<?php
foreach(["abc","/a","","\\a\\","/a/Q","(a","{a{b}","/a/b/","  /a/i","#a#i "] as $p){ var_dump(preg_match($p,"a")); } var_dump(preg_replace("/a","b","a"), preg_split("a","a"), preg_match_all("/a/e","a"), preg_grep("",["a"]), preg_replace_callback("/a/z",fn($m)=>1,"a"));
