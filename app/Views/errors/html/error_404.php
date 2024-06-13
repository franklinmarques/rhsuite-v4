<?php

/**
 * @var $message
 */

echo view('errors/html/error', ['statusCode' => 404, 'statusText' => 'Not Found', 'message' => $message]);
