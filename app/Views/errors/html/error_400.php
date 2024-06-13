<?php

/**
 * @var $message
 */

echo view('errors/html/error', ['statusCode' => 400, 'statusText' => 'Bad Request', 'message' => $message]);
