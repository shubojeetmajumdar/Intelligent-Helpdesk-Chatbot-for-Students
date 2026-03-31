<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $msg = strtolower($_POST['message']);

    if(strpos($msg, "admission") !== false){
        echo "Admission starts in June. Visit admin office or website.";
    }
    elseif(strpos($msg, "fees") !== false){
        echo "Fees vary by course. Contact accounts section.";
    }
    elseif(strpos($msg, "timing") !== false){
        echo "College timing is 9 AM to 4 PM.";
    }
    else{
        echo "Sorry, I can only answer college-related questions.";
    }
}
?>