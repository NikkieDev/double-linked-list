<?php
//
// [UNRELATED Notes]
// Doubly linked list
// make a data structure, value with a next and previous
// LEAF NODE structure
// The program to be made, you have a list. You need to keep this list sorted, even with new insertions.
// Do this using LeafNodes, and with a new insertion, place it in the RIGHT place.


include_once "NList.php";

$arr = [5,1,7,6,7,8,4,9,9,0,4,123,884,2,8];
$nList = new NList();

for ($i = 0; $i < count($arr); $i++)
	$nList->keepAsc($arr[$i]);

$nList->keepAsc(4);
$arr = $nList->readFromHeadTillTail();

var_dump($arr);
