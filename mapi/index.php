<?php

header("Status: 404 Not Found");
$data['error'] = "Permissions Denied!";
$data['message'] = "Invalid call to api";
echo json_encode($data);
exit;
//header('Location:/mapi/home');
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

