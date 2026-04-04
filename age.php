<?php
// PHP program for
// age calculator
 
// function to calculate
// current age
function findAge(int $current_date, int $current_month,
                 int $current_year, int $birth_date,
                 int $birth_month, int $birth_year)
{
     
    // days of every month
    $month = array(31, 28, 31, 30, 31, 30,
                   31, 31, 30, 31, 30, 31 );
 
    // if birth date is greater
    // than current date
    // then do not count this
    // month and add 30 to the
    // date so as to subtract
    // the date and get the
    // remaining days
    if ($birth_date > $current_date)
    {
        $current_date = $current_date +
                        $month[$birth_month - 1];
        $current_month = $current_month - 1;
    }
 
    // if birth month exceeds
    // current month, then do
    // not count this year and
    // add 12 to the month so
    // that we can subtract and
    // find out the difference
    if ($birth_month > $current_month)
    {
        $current_year = $current_year - 1;
        $current_month = $current_month + 12;
    }
 
    // calculate date, month, year
    $calculated_date = $current_date -
                       $birth_date;
    $calculated_month = $current_month -
                        $birth_month;
    $calculated_year = $current_year -
                       $birth_year;
 
    // print the present age
    echo "Present Age\nYears:",$calculated_year,
         " " , "Months:", $calculated_month, " ",
                       "Days:", $calculated_date;
                                 
}
 
    // Driver Code
    // current dd// mm/yyyy
    $current_date = 7;
    $current_month = 12;
    $current_year = 2017;
 
    // birth dd// mm// yyyy
    $birth_date = 16;
    $birth_month = 12;
    $birth_year = 2009;
 
    // function call to print age
    findAge($current_date, $current_month,
            $current_year, $birth_date,
            $birth_month, $birth_year);
             
// This code is contributed by anuj_67.
?>