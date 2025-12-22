<?php
class classFactorial
{
    public function factorial($num)
    {
        $fac=1;
    
        for($i=1;$i<=$num;$i++)
        {
            $fac*=$i;
    
        }
        return $fac;
    }
}
$obj = new classFactorial();
echo $obj->factorial(5);
?>