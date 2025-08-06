<?php

namespace App\Traits;

use Illuminate\Http\Response;

trait ApiResponser
{

    protected function successResponse($message = null, $data = null, $code = 200)
	{
		return response()->json([
			'status'=> 'success',
			'message' => $message,
			'data' => $data
		], $code);
	}

	protected function errorResponse($message = null, $data = null, $errors = null, $code = Response::HTTP_INTERNAL_SERVER_ERROR)
	{
		$code = (is_string($code) || $code < 100 || $code > 600) ? Response::HTTP_INTERNAL_SERVER_ERROR : $code;
		return response()->json([
			'status'=>'error',
			'message' => $message,
			'data' => $data,
			'errors' => $errors,
		], $code);
	}

}