<?php
class ConvertString
{
    public function ConvertDate($str)
    {
        $time=strtotime($str);
        $newformat = date('Y-m-d',$time);

echo $newformat;
    }
}
$obj=new ConvertString();
$obj->ConvertDate("12-08-2004")
?>