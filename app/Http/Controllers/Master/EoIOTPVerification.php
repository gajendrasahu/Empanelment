<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Services\FeatureService;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendEoIVerificationOTPMail;

class EoIOTPVerification extends Controller
{
	// OTP VERIFICATION FOR EoI submission

	public function sendEoIVerificationOtp(Request $request)
	{
		try
		{

			$request->validate([
				'name'  => 'required|string|max:150',
				'email' => 'required|email|max:255',
			]);

			$name = $request->name;
			$email = strtolower(trim($request->email));

			// Generate OTP
			$otp = (string) random_int(100000, 999999);

			$cacheKey = 'eoi_email_otp_' . sha1($email);

			// Store OTP for 5 minutes
			Cache::put(
				$cacheKey,
				[
					'otp' => hash('sha256', $otp),
					'name' => $name
				],
				now()->addMinutes(5)
			);

			$departmentId = session('departmentId');

			$departmentname = DB::table('department_tbl')
				->where('departmentid', $departmentId)
				->value('departmentname');

			// Send OTP email
			Mail::to($email)->send(new SendEoIVerificationOTPMail($otp, $departmentname));

			return response()->json([
				'success'	=>	true,
				'message'	=> 	'OTP sent successfully to your email address.'
			]);

		}
		catch (\Illuminate\Validation\ValidationException $e)
		{
			throw $e;
		}
		catch (\Throwable $e)
		{
			Log::error('EOI OTP Sending Failed', [
				'message'	=>	$e->getMessage(),
				'file' 		=> 	$e->getFile(),
				'line' 		=> 	$e->getLine(),
				'trace' 	=> 	$e->getTraceAsString()
			]);

			if(isset($cacheKey))
			{
				Cache::forget($cacheKey);
			}

			return response()->json([
				'success'	=>	false,
				'message' 	=> 	'Unable to send OTP. Please try again.'
			], 500);
		}
	}

	// Verify OTP

	public function verifyEoITorOtp(Request $request)
	{
		$request->validate([
			'name'	=> 	'required|string|max:150',
			'email'	=> 	'required|email|max:255',
			'otp'	=> 	'required|digits:6',
		]);

		$name	=	strtolower(trim($request->name));
		$email	=	strtolower(trim($request->email));

		$cacheKey = 'eoi_email_otp_'.sha1($email);

		$otpData = Cache::get($cacheKey);

		if (!$otpData) {
			return response()->json([
				'success' => false,
				'message' => 'OTP expired or not found. Please request a new OTP.'
			]);
		}

		// Limit incorrect OTP attempts
		$attemptKey = 'eoi_otp_verify_' . sha1($email);

		$submittedOtp = hash('sha256', $request->otp);

		if (!hash_equals($otpData['otp'], $submittedOtp)) {

			return response()->json([
				'success' => false,
				'message' => 'Invalid OTP. Please try again.'
			]);
		}

		// OTP successfully verified
		Cache::forget($cacheKey);

		// Store verification in session
		session([
			'eoi_email_verified' => true,
			'eoi_verified_email' => $email,
			'eoi_verified_name' => $name,
		]);

		return response()->json([
			'success' => true,
			'message' => 'Email verified successfully.'
		]);
	}
}
