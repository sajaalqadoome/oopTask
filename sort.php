<?php
class SortArrayClass
{
    public function SortArray($arr)

    {
        sort($arr);
        return $arr;
    }
}

$obj=new SortArrayClass();
$sortarray=$obj->SortArray([11, -2, 4, 35, 0, 8, -9]);
print_r($sortarray);
?>