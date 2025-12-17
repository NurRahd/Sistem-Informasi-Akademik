<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Standard API JSON response helper
 * Usage: api_response(['status'=>true,'data'=>$x]);
 * It sets Content-Type and outputs JSON then exits.
 */
if (!function_exists('api_response')) {
    function api_response($payload, $http_code = 200) {
        // ensure payload is an array or object
        if (!is_array($payload) && !is_object($payload)) {
            $payload = ['status' => (bool)$payload];
        }

        // set headers
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code($http_code);
        }

        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        // make sure script stops after sending API response
        exit(0);
    }
}
