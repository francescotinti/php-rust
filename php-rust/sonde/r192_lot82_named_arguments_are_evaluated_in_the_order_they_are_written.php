<?php
function say($x) { echo "[$x]"; return $x; }
echo str_pad(string: say('a'), length: say(5), pad_string: say('-')), "\n";
echo str_pad(pad_string: say('-'), length: say(5), string: say('a')), "\n";
$q = [2, 1]; echo json_encode(array_slice(length: say(1), offset: say(0), array: $q)), "\n";
echo substr(offset: say(1), string: say('hello')), "\n";
echo json_encode(in_array(haystack: [say(1)], needle: say(1), strict: true)), "\n";
echo implode(array: [say('x'), say('y')], separator: say(',')), "\n";
$k = [2, 1]; echo json_encode(array_slice(length: 1, offset: 0, array: $k)), "\n";
