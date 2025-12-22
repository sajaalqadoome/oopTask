<?php
class CalculateDate
{
    public function Calc($date1,$date2)
    {
$d1 = new DateTime($date1);
$d2 = new DateTime($date2);

$Result=$d1->diff($d2);
        echo "Difference: {$Result->y} years, {$Result->m} months, {$Result->d} days";

    }
}

$obj=new CalculateDate();
$obj->Calc("1981-11-03", "2013-09-04");


?>