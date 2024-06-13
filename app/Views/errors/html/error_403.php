<?php

/**
 * @var $message
 */

echo view('errors/html/error', ['statusCode' => 403, 'statusText' => 'Forbidden', 'message' => $message]);
