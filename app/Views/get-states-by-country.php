<?php
echo '<option value="" selected hidden>Select State</option>';
foreach ($allstates as $row)
{
    echo '<option value="'.$row->id.'"> '.$row->name.' </option>';
}
?>