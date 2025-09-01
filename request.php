<?php

$requestParams = array(
'command' => 'AUTHORIZATION',
'access_code' => 'qTpsOOzHKdrFooJpoE10',
'merchant_identifier' => '6f07c0ec',
'merchant_reference' => 'sd1254-yu898',
'amount' => '10000',
'currency' => 'AED',
'language' => 'en',
'customer_email' => 'saddam@sigmads.com',
'signature' => '2937014b8e472120d3eb7064798450e243854a9f8ce9212db797707c303c33b6',

);


$redirectUrl = 'https://sbcheckout.payfort.com/FortAPI/paymentPage';
echo "<html xmlns='https://www.w3.org/1999/xhtml'>\n<head></head>\n<body>\n";
echo "<form action='$redirectUrl' method='post' name='frm'>\n";
foreach ($requestParams as $a => $b) {
    echo "\t<input type='hidden' name='".htmlentities($a)."' value='".htmlentities($b)."'>\n";
}
echo "\t<script type='text/javascript'>\n";
echo "\t\tdocument.frm.submit();\n";
echo "\t</script>\n";
echo "</form>\n</body>\n</html>";

 ?>