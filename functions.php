<?php

function dd($value){
    echo "<pre>";
    var_dump($value);
    echo "</pre>";
    die();
}


function urlIs($url){
    return $_SERVER['REQUEST_URI'] === $url;
}

function authorize($condetion, $status = Response::FORBIDDEN){
    if(!$condetion) abort($status);
}