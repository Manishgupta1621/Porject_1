<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class GmailApiMailer
{
    /**
     * Send an HTML email via Gmail API using a Google Service Account with domain-wide delegation.
     *
     * @param string $toEmail
     * @param string $subject
     * @param string $htmlBody
     * @param string $fromEmail
     * @param string $fromName
     * @param string|null $delegatedUser Email to impersonate (must be a Workspace user). Defaults to $fromEmail
     * @return bool
     */
    public function send($toEmail, $subject, $htmlBody, $fromEmail, $fromName, $delegatedUser = null)
    {
        $serviceAccountPath = FCPATH . 'service-account.json';
        if (!file_exists($serviceAccountPath)) {
            log_message('error', 'GmailApiMailer: service-account.json not found at ' . $serviceAccountPath);
            return false;
        }

        $delegatedUser = $delegatedUser ?: $fromEmail;

        $json = json_decode(file_get_contents($serviceAccountPath), true);
        if (!is_array($json)) {
            log_message('error', 'GmailApiMailer: Invalid service-account.json');
            return false;
        }

        $clientEmail = $json['client_email'] ?? '';
        $privateKey = $json['private_key'] ?? '';
        $tokenUri   = $json['token_uri'] ?? 'https://oauth2.googleapis.com/token';
        if ($clientEmail === '' || $privateKey === '') {
            log_message('error', 'GmailApiMailer: Missing client_email/private_key in service-account.json');
            return false;
        }

        $accessToken = $this->createAccessToken($clientEmail, $privateKey, $tokenUri, $delegatedUser);
        if (!$accessToken) {
            return false; // error already logged
        }

        $rawMime = $this->buildRawMime($toEmail, $subject, $htmlBody, $fromEmail, $fromName);
        $rawB64  = rtrim(strtr(base64_encode($rawMime), '+/', '-_'), '=');

        $sendUrl = 'https://gmail.googleapis.com/gmail/v1/users/me/messages/send';
        $payload = json_encode(['raw' => $rawB64]);

        $ch = curl_init($sendUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_TIMEOUT => 30,
        ]);
        $resp = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($resp === false || $http >= 300) {
            $err = curl_error($ch);
            curl_close($ch);
            log_message('error', 'GmailApiMailer: Gmail send failed. HTTP ' . $http . ' Resp: ' . $resp . ' Err: ' . $err);
            return false;
        }
        curl_close($ch);
        return true;
    }

    private function createAccessToken($clientEmail, $privateKey, $tokenUri, $delegatedUser)
    {
        $now = time();
        $jwtHeader = $this->base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $jwtClaim  = $this->base64Url(json_encode([
            'iss'   => $clientEmail,
            'scope' => 'https://www.googleapis.com/auth/gmail.send',
            'aud'   => $tokenUri,
            'exp'   => $now + 3600,
            'iat'   => $now,
            'sub'   => $delegatedUser,
        ]));
        $unsigned = $jwtHeader . '.' . $jwtClaim;

        $pkey = openssl_pkey_get_private($privateKey);
        if (!$pkey) {
            log_message('error', 'GmailApiMailer: Invalid private key');
            return false;
        }
        $signature = '';
        $ok = openssl_sign($unsigned, $signature, $pkey, 'sha256');
        openssl_pkey_free($pkey);
        if (!$ok) {
            log_message('error', 'GmailApiMailer: Failed to sign JWT');
            return false;
        }
        $jwt = $unsigned . '.' . $this->base64Url($signature);

        $post = http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt,
        ]);

        $ch = curl_init($tokenUri);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_POSTFIELDS => $post,
            CURLOPT_TIMEOUT => 30,
        ]);
        $resp = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($resp === false || $http >= 300) {
            $err = curl_error($ch);
            curl_close($ch);
            log_message('error', 'GmailApiMailer: Token request failed. HTTP ' . $http . ' Resp: ' . $resp . ' Err: ' . $err);
            return false;
        }
        curl_close($ch);
        $data = json_decode($resp, true);
        if (!isset($data['access_token'])) {
            log_message('error', 'GmailApiMailer: Token response missing access_token. Resp: ' . $resp);
            return false;
        }
        return $data['access_token'];
    }

    private function buildRawMime($toEmail, $subject, $htmlBody, $fromEmail, $fromName)
    {
        $eol = "\r\n";
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $fromHeader = sprintf('%s <%s>', $this->encodeDisplayName($fromName), $fromEmail);

        $headers = [
            'From: ' . $fromHeader,
            'To: ' . $toEmail,
            'Subject: ' . $encodedSubject,
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];

        return implode($eol, $headers) . $eol . $eol . $htmlBody;
    }

    private function encodeDisplayName($name)
    {
        // Encode non-ASCII names per RFC 2047
        if (preg_match('/[^\x20-\x7E]/', $name)) {
            return '=?UTF-8?B?' . base64_encode($name) . '?=';
        }
        return $name;
    }

    private function base64Url($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}

/* End of file GmailApiMailer.php */
/* Location: ./application/libraries/GmailApiMailer.php */


