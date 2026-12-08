<?php

namespace App\Classes;

use Illuminate\Support\Facades\Log;

class ErrorCustomizer 
{
	public function error($e, $trace = false)
	{
		$error = [
			'message' => $e->getMessage(),
			'file' => $e->getFile(), 
			'line' => $e->getLine()
		];

		if($trace) {
			$error['trace'] = $e->getTrace();
		}

		Log::error('Error: ', $error);
	}
}