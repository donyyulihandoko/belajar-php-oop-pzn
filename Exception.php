<?php
require_once "exception/ValidationException.php";
require_once "data/LoginRequest.php";
require_once "helper/Validation.php";

$loginRequest = new LoginRequest();
$loginRequest->username = "Dony";
// $loginRequest->password = "password";
try {
    validationLoginRequest(($loginRequest));
    echo "Valid" . PHP_EOL;
} catch (ValidationException  | Exception $exception) {
    echo "Error : {$exception->getMessage()}" . PHP_EOL;

    var_dump($exception->getTrace());
    echo $exception->getTraceAsString();
}
// catch (Exception $exception) {
//     echo "Error : {$exception->getMessage()}" . PHP_EOL;
// } 
finally {
    echo "ERROR ATAU ENGGA AKAN TETAP DIEKSEKUSI" . PHP_EOL;
}
