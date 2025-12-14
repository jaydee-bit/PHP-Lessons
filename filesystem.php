<?php
// filesystem example - part 1
//$qoutes = readfile('readme.txt'); // readfile returns number of bytes read
//echo $qoutes . '<br>';
$file = 'readme.txt';
if (file_exists($file)) {
    //echo 'The file exists<br>';
    echo readfile($file) . '<br>'; // read and output the file content

    //open the file for reading
    $handle = fopen($file, 'r'); // r - read only mode
    //$data = fread($handle, filesize($file)); // fread - read file content
    //echo $data;

    //read a single line from the file
    //$line = fgets($handle); // fgets - read single line
    //echo $line;

    //read a single character
    //$char = fgetc($handle); // fgetc - read single character
    //echo $char;

    //fclose($handle); // close the file handle
} else {
    echo 'The file does not exist';
}
