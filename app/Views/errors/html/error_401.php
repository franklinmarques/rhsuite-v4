<?php

/**
 * @var $message
 */

echo view('errors/html/error', ['statusCode' => 401, 'statusText' => 'Unauthorized', 'message' => $message]);
