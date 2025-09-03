<?php
/**
 * SMS helper
 * Uses Twilio if TWILIO credentials are configured and SMS_ENABLED is true; otherwise logs to file.
 */

function smsIsEnabled(): bool {
    return defined('SMS_ENABLED') && SMS_ENABLED === true;
}

function sendSms(string $toPhoneE164, string $message): bool {
    // Basic guards
    $toPhoneE164 = trim($toPhoneE164);
    $message = trim($message);

    if ($toPhoneE164 === '' || $message === '') {
        return false;
    }

    // If Twilio configured
    if (smsIsEnabled() && defined('TWILIO_SID') && TWILIO_SID && defined('TWILIO_TOKEN') && TWILIO_TOKEN && defined('TWILIO_FROM') && TWILIO_FROM) {
        try {
            // Lazy load Twilio via simple REST call to avoid external deps
            $sid = TWILIO_SID;
            $token = TWILIO_TOKEN;
            $from = TWILIO_FROM;

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.twilio.com/2010-04-01/Accounts/' . rawurlencode($sid) . '/Messages.json');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERPWD, $sid . ':' . $token);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                'From' => $from,
                'To' => $toPhoneE164,
                'Body' => $message,
            ]));

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($response === false || $httpCode >= 400) {
                $error = curl_error($ch) ?: ('HTTP ' . $httpCode . ' Body: ' . $response);
                if (function_exists('logError')) {
                    logError('Twilio SMS send failed: ' . $error);
                }
                curl_close($ch);
                return false;
            }
            curl_close($ch);
            return true;
        } catch (Throwable $e) {
            if (function_exists('logError')) {
                logError('Twilio SMS exception: ' . $e->getMessage());
            }
            return false;
        }
    }

    // Fallback: log to file
    if (defined('LOG_PATH')) {
        $timestamp = date('Y-m-d H:i:s');
        @file_put_contents(LOG_PATH . 'sms.log', "[$timestamp] To: $toPhoneE164 | $message" . PHP_EOL, FILE_APPEND | LOCK_EX);
        return true;
    }

    return false;
}

/**
 * Helper to attempt formatting a Ghana number to E.164 if needed.
 * Assumes Ghana default if number starts with 0 and no country code provided.
 */
function normalizePhoneToE164(string $rawPhone, string $defaultCountryCode = '+233'): string {
    $digits = preg_replace('/[^0-9+]/', '', $rawPhone);
    if ($digits === '') return '';

    // Already E.164
    if (strpos($digits, '+') === 0) return $digits;

    // Starts with 0 -> replace leading 0 with default country code
    if ($digits[0] === '0') {
        return $defaultCountryCode . substr($digits, 1);
    }

    // Otherwise assume it's already in international without plus
    return '+' . $digits;
}
