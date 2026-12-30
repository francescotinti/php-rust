<?php
$fp = fopen("php://memory", "w+"); var_dump(fputcsv($fp, ["a", "b"], escape: "")); rewind($fp); var_dump(fgetcsv($fp, escape: "")); var_dump(str_getcsv("a,b", escape: "")); var_dump(fputcsv($fp, ["a"], eol: "\r\n"));
try { fputcsv($fp, ["a"], nope: 1); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
var_dump(trim(string: " a "), rtrim("xa", characters: "a"), wordwrap("aaa bbb", cut_long_words: true), wordwrap("aaa bbb ccc", width: 3, cut_long_words: true), ucwords(string: "a b-c"), bin2hex(chunk_split(string: "abcd")), ltrim(characters: "x", string: "xa"), chop(string: "a  "), count(timezone_identifiers_list(countryCode: "IT")) > 0);
