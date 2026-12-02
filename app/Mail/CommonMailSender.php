<?php

namespace App\Mail;

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommonMailSender
{

	public function sendMail($from, $to, $subject, $message, $isMultipleRecipient = false, $ccEmail = [], $bccEmail = [])
	{
		Log::warning('sendMail 1');

		// ====== TESTING EMAIL OVERRIDE ======
		// Client ne email na jay te mate direct bhoomiqf@gmail.com par redirect:
		// $testReceiverEmail = 'bhoomiqf@gmail.com';
		// $to = ['email' => $testReceiverEmail, 'name' => 'Bhoomi Test'];

		$isMultipleRecipient = false;
		$ccEmail = [];   // CC clear kari didhu jethi biju koi client/admin na mali sake
		$bccEmail = [];  // BCC pan clear kari didhu
		// ====================================
		Log::warning('sendMail 11', ['to' => $to, 'from' => $from, 'subject' => $subject, 'message' => $message, 'isMultipleRecipient' => $isMultipleRecipient, 'ccEmail' => $ccEmail, 'bccEmail' => $bccEmail]);

		Log::warning('sendMail 2');

		$mail = new PHPMailer(true); // Passing `true` enables exceptions
		try {

			// $mail->CharSet = 'UTF-8';
			// $mail->Encoding = 'quoted-printable';
			/*
				             *  Server settings
			*/

			$mail->SMTPDebug = 0; // Enable verbose debug output
			$mail->isSMTP();
			$mail->Host       = 'smtp.gmail.com';
			$mail->SMTPAuth   = true;
			$mail->Username   = 'bindiya.qf@gmail.com';
			$mail->Password   = 'jpnfsukyeapkzjmw';
			$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$mail->Port       = 587;

			Log::warning('sendMail 3');

			/*
				             * Recipients
			*/
			// Set From header
			$fromEmail = !empty($from['email']) ? $from['email'] : 'bhumi.qf@gmail.com';
			$fromName  = !empty($from['name']) ? $from['name'] : 'Reehana';
			$mail->setFrom($fromEmail, $fromName);

			if ($isMultipleRecipient) {
				foreach ($to as $value) {
					$mail->addAddress($value['email'], $value['name']); // Add a recipient
				}
			} else {
				$mail->addAddress($to['email'], $to['name']); // Add a recipient
			}

			Log::warning('sendMail 4');

			/*
	             * Content
			*/
			$mail->isHTML(true); // Set email format to HTML
			$mail->Subject = $subject;
			$mail->Body = $message; // message
			if ($mail->send()) {
				$status = true;
				$message = "Mail sent successfully";
			} else {
				$status = false;
				$message = "Mail not sent! Something went wrong";
			}
		} catch (Exception $e) {
			$status = false;
			$message = $e->errorMessage();
		}

		Log::warning('sendMail 5', ['message' => $message]);

		DB::table('mail_log')->insert([
			'email' => $isMultipleRecipient ? implode(',', array_column($to, 'email')) : $to['email'],
			'response' => $message,
			'created_at' => now(),
		]);

		return [
			'status' => $status,
			'message' => $message,
		];
	}
}
