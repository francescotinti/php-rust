<?php
class AI implements IteratorAggregate { #[ReturnTypeWillChange] function getIterator(){ return new stdClass; } } foreach (new AI as $v) {} echo "no\n";
