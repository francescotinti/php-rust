<?php
$c = fn($p, $cl) => 'C:' . strlen($cl) . ':"' . $cl . '":' . strlen($p) . ':{' . $p . '}'; $std = 'O:8:"stdClass":0:{}';
$u = unserialize('a:3:{i:0;' . $std . 'i:1;' . $c('x:i:0;r:2;;m:a:0:{}', 'ArrayObject') . 'i:2;r:2;}'); var_dump($u[2] === $u[0]);
$u = unserialize('a:2:{i:0;' . $c('i:0;:' . $std . ':r:4;', 'SplDoublyLinkedList') . 'i:1;r:4;}'); var_dump($u[0][0] === $u[1], $u[0][1] === $u[1]);
$u = unserialize('a:2:{i:0;' . $c('x:i:1;' . $std . ',i:3;;m:a:1:{s:1:"p";i:4;}', 'SplObjectStorage') . 'i:1;r:4;}'); var_dump($u[0]->contains($u[1]));
$in = $c('i:0;:i:9;', 'SplDoublyLinkedList'); $u = unserialize('a:2:{i:0;' . $c('i:0;:' . $in . ':i:8;', 'SplDoublyLinkedList') . 'i:1;R:6;}'); echo json_encode([count($u[0]), $u[0][1], $u[1]]), "\n";
try { var_dump(@unserialize('a:2:{i:0;' . $c('i:0;:i:', 'SplDoublyLinkedList') . 'i:1;i:1;}')); } catch (Exception $e) { echo get_class($e), $e->getMessage(), "\n"; }
