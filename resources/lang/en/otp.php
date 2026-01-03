<?php

return [
    // OTP sending
    'otp_sent_success' => 'OTP sent successfully. Please check your email.',
    'otp_sent_failed' => 'Failed to send OTP email. Please try again.',
    'otp_sent_registration' => 'OTP sent for registration. Please check your email.',
    'otp_sent_login' => 'OTP sent for login. Please check your email.',
    'otp_sent_password_reset' => 'OTP sent for password reset. Please check your email.',
    'otp_sent_verification' => 'OTP sent for verification. Please check your email.',

    // OTP verification
    'otp_verified_success' => 'OTP verified successfully.',
    'otp_invalid' => 'Invalid OTP.',
    'otp_expired' => 'OTP expired or not found. Please request a new OTP.',
    'otp_max_attempts' => 'Too many failed attempts. Please request a new OTP.',
    'email_verified_success' => 'Email verified successfully. You can now complete registration.',

    // Attempts
    'attempts_remaining' => 'Attempts remaining: :count',

    // Expiry
    'expires_in_minutes' => 'Expires in :minutes minutes',
    'expires_in_seconds' => 'Expires in :seconds seconds',
];
