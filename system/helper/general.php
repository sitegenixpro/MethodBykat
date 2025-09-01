<?php

function token($length = 32) {
    // Create random token
    $string = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';

    $max = strlen($string) - 1;

    $token = '';

    for ($i = 0; $i < $length; $i++) {
        $token .= $string[mt_rand(0, $max)];
    }

    return $token;
}

/**
 * Backwards support for timing safe hash string comparisons
 * 
 * http://php.net/manual/en/function.hash-equals.php
 */
if (!function_exists('hash_equals')) {

    function hash_equals($known_string, $user_string) {
        $known_string = (string) $known_string;
        $user_string = (string) $user_string;

        if (strlen($known_string) != strlen($user_string)) {
            return false;
        } else {
            $res = $known_string ^ $user_string;
            $ret = 0;

            for ($i = strlen($res) - 1; $i >= 0; $i--)
                $ret |= ord($res[$i]);

            return !$ret;
        }
    }

}

function dev($data) {
    echo '<pre>' . print_r($data, true) . '<hr></pre>';
}

function generate_slug($text) {

    $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = strtolower($text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    if (empty($text)) {
        return '';
    }
    return $text;
}
function vimeoVideo($video_id) {
        return file_get_contents('https://vimeo.com/api/oembed.json?url=https://vimeo.com/' . $video_id);
    }