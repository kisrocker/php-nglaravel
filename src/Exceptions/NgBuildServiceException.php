<?php

namespace rocker\NgLaravel\Exceptions;

use Exception;

class NgBuildServiceException extends Exception
{
  protected $message = 'There was a problem with NgBuilderService. Please run `npm start` or `npm run build` first.';
}