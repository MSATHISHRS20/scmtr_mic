<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Icegate_lib
{
    const URL_AUTHENTICATE = 'https://apiwso2uat.icegate.gov.in/Authentication/v1.0/api/authenticate';
    const URL_UPLOAD_FILE  = 'https://apiwso2uat.icegate.gov.in/uploadFile/1.0/api/inbound/uploadFile';
    const URL_GET_ACK      = 'https://apiwso2uat.icegate.gov.in/uploadFile/1.0/api/outbound/getAck';

    const AES_KEY_SIZE = 16; // 128-bit

    private $certPath;

    public function __construct()
    {
        $this->certPath = APPPATH . 'certs/icegate_public.pem';
        log_message('info', 'Icegate_lib initialized. Cert Path: ' . $this->certPath);
    }

    // =========================================================
    // TOKEN
    // =========================================================
    public function getToken($icegateId, $password)
    {
        log_message('debug', '===== TOKEN API START =====');

        try {
            $payload = $this->encryptCredentials($icegateId, $password);
            log_message('debug', 'Encrypted Payload: ' . json_encode($payload));
        } catch (Exception $e) {
            log_message('error', 'Encryption failed: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }

        $ch = curl_init(self::URL_AUTHENTICATE);
        $headers = ['Content-Type: application/json'];

        log_message('debug', 'Request URL: ' . self::URL_AUTHENTICATE);
        log_message('debug', 'Request Headers: ' . json_encode($headers));

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            log_message('error', 'cURL Error: ' . curl_error($ch));
            return ['success' => false, 'message' => curl_error($ch)];
        }

        log_message('debug', 'Raw Response: ' . $response);

        $data = json_decode($response, true);
        log_message('debug', 'Decoded Response: ' . json_encode($data));

        // Normalise: add 'success' key based on status field
        if (!empty($data['status']) && strtoupper($data['status']) === 'SUCCESS') {
            $data['success'] = true;
        } else {
            $data['success'] = false;
        }

        log_message('debug', '===== TOKEN API END =====');
        return $data;
    }

    // =========================================================
    // SUBMIT FILE
    // =========================================================
    public function submitWithFile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'POST required'
            ], 405);
        }

        $recordId = $this->input->post('record_id');

        if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'File is required'
            ], 400);
        }

        // ================= ORIGINAL FILE NAME =================
        $originalName = $_FILES['file']['name'];

        // ================= EXTRACT reportingEvent FROM FILE NAME =================
        $parts = explode('_', $originalName);

        if (count($parts) < 3) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Invalid file name format'
            ], 400);
        }

        $reportingEvent = strtoupper($parts[2]);
        log_message('error', 'REPORTING EVENT FROM FILE: ' . $reportingEvent);

        // ================= VALIDATE EVENT =================
        $validEvents = ['SF', 'ST', 'SFCN', 'DP', 'ASR'];

        if (!in_array($reportingEvent, $validEvents)) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Invalid reportingEvent in file name'
            ], 400);
        }

        // ================= SAVE FILE =================
        $uploadDir = FCPATH . 'uploads/temp/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filePath = $uploadDir . $originalName;

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'File upload failed'
            ], 400);
        }

        // ================= GET JOB NO FROM JSON =================
        $json = file_get_contents($filePath);
        $data = json_decode($json, true);

        $jobNo = $data['master']['declaration']['jobNo'] ?? '';

        if (empty($jobNo)) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'jobNo missing in JSON'
            ], 400);
        }

        // ================= DB CHECK =================
        if ($reportingEvent === 'DP') {
            $exists = $this->db
                ->where('jobNo', $jobNo)
                ->where('dp_reportingEvent', $reportingEvent)
                ->get('dp_report')
                ->row_array();

            $table = 'dp_report';

        } elseif ($reportingEvent === 'ASR') {
            $exists = $this->db
                ->where('jobNo', $jobNo)
                ->where('asr_reportingEvent', $reportingEvent)
                ->get('asr_report')
                ->row_array();

            $table = 'asr_report';

        } else {
            $exists = $this->db
                ->where('jobNo', $jobNo)
                ->where('reportingEvent', $reportingEvent)
                ->get('stuffingreport')
                ->row_array();

            $table = 'stuffingreport';
        }

        if (!$exists) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Record not found'
            ], 400);
        }

        // ================= TOKEN =================
        $auth = $this->getToken('INMAA1SLP1', 'Sattva@1234');

        if (empty($auth['accessToken'])) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Token failed'
            ], 401);
        }

        $token = $auth['accessToken'];

        // ================= ICEGATE API =================
        $ch = curl_init();

        $postFields = [
            'file' => new CURLFile($filePath, 'application/json', $originalName)
        ];

        curl_setopt_array($ch, [
            CURLOPT_URL            => self::URL_UPLOAD_FILE,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $postFields,
            CURLOPT_HTTPHEADER     => [
                'token: ' . $token,
                'ncodeflag: true'
            ],
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => curl_error($ch)
            ], 500);
        }

        curl_close($ch);

        $result = json_decode($response, true);
        log_message('error', 'ICEGATE RESPONSE: ' . json_encode($result));

        // ================= SUCCESS =================
        if (!empty($result['uniqueId'])) {
            $this->db->update($table, [
                'icegate_unique_id'     => $result['uniqueId'],
                'icegate_submit_status' => 'SUCCESS',
                'icegate_submitted_at'  => date('Y-m-d H:i:s')
            ], ['manifesto_container_id' => $recordId]);

            return $this->jsonResponse([
                'status'   => 'SUCCESS',
                'uniqueId' => $result['uniqueId']
            ]);
        }

        // ================= FAILED =================
        $this->db->update($table, [
            'icegate_submit_status' => 'FAILED'
        ], ['manifesto_container_id' => $recordId]);

        return $this->jsonResponse([
            'status'  => 'FAILED',
            'message' => $result['errorMessage'] ?? 'Upload failed'
        ], 400);
    }

    // =========================================================
    // ACK
    // =========================================================
    public function getAcknowledgement($token, $senderId, $uniqueId)
    {
        $payload = json_encode([
            "senderId" => $senderId,
            "uniqueId" => $uniqueId
        ]);

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => self::URL_GET_ACK,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'token: ' . $token,
                'Content-Type: application/json'
            ],
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            log_message('error', 'ACK CURL ERROR: ' . curl_error($ch));
            return ['success' => false];
        }

        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        // ================= MULTIPART HANDLE =================
        if (strpos($contentType, 'multipart') !== false) {
            preg_match('/boundary=(.*)$/', $contentType, $matches);
            $boundary = trim($matches[1]);
            return $this->parseMultipartResponse($response, $boundary);
        }

        return [
            'success' => true,
            'meta'    => json_decode($response, true)
        ];
    }

    private function parseMultipartResponse($response, $boundary)
    {
        $parts = explode('--' . $boundary, $response);

        $result = [
            'meta'        => null,
            'fileName'    => null,
            'fileContent' => null
        ];

        foreach ($parts as $part) {
            $part = trim($part);

            if (empty($part) || $part == '--') {
                continue;
            }

            if (strpos($part, 'name="meta"') !== false) {
                $jsonStart = strpos($part, '{');
                if ($jsonStart !== false) {
                    $json = substr($part, $jsonStart);
                    $result['meta'] = json_decode(trim($json), true);
                }
            }

            if (strpos($part, 'name="file"') !== false) {
                if (preg_match('/filename="([^"]+)"/', $part, $matches)) {
                    $result['fileName'] = $matches[1];
                }

                $sections = explode("\r\n\r\n", $part, 2);

                if (isset($sections[1])) {
                    $fileContent = trim($sections[1]);
                    $fileContent = preg_replace('/--$/', '', $fileContent);
                    $result['fileContent'] = trim($fileContent);
                }
            }
        }

        return $result;
    }

    // =========================================================
    // ENCRYPTION
    // =========================================================
    // FIX: The API requires RSA/ECB/OAEPWithSHA-256AndMGF1Padding
    //      PHP's OPENSSL_PKCS1_OAEP_PADDING uses SHA-1 (not SHA-256).
    //      We must use openssl_public_encrypt with NO_PADDING and
    //      manually apply OAEP encoding with SHA-256 + MGF1(SHA-256).
    // =========================================================
    private function encryptCredentials($icegateId, $password)
    {
        log_message('debug', '===== ICEGATE ENCRYPT START =====');

        // STEP 1: JSON
        $json = json_encode([
            "icegateID" => $icegateId,
            "password"  => $password
        ]);
        log_message('debug', 'Plain JSON: ' . $json);

        // STEP 2: Generate 128-bit AES key
        $aesKey = random_bytes(16);
        log_message('debug', 'AES KEY (base64): ' . base64_encode($aesKey));

        // STEP 3: AES-128-ECB encrypt (matches Java Cipher.getInstance("AES") default)
        $encryptedDataRaw = openssl_encrypt(
            $json,
            'AES-128-ECB',
            $aesKey,
            OPENSSL_RAW_DATA
        );

        if ($encryptedDataRaw === false) {
            throw new Exception('AES encryption failed: ' . openssl_error_string());
        }

        $encryptedData = base64_encode($encryptedDataRaw);
        log_message('debug', 'AES Encrypted Data: ' . $encryptedData);

        // STEP 4: Load certificate and extract public key
        $certContent = file_get_contents($this->certPath);
        if ($certContent === false) {
            throw new Exception('Cannot read certificate file: ' . $this->certPath);
        }

        $publicKey = openssl_pkey_get_public($certContent);
        if (!$publicKey) {
            throw new Exception('Invalid public key: ' . openssl_error_string());
        }

        $keyDetails = openssl_pkey_get_details($publicKey);
        if (!$keyDetails) {
            throw new Exception('Cannot get key details');
        }

        $keySize = $keyDetails['bits'] / 8; // e.g. 256 bytes for RSA-2048

        // STEP 5: RSA-OAEP with SHA-256 + MGF1(SHA-256)
        // PHP's OPENSSL_PKCS1_OAEP_PADDING uses SHA-1. We need SHA-256.
        // Solution: manually build OAEP padding then use OPENSSL_NO_PADDING.
        $oaepPadded = $this->oaepPad($aesKey, $keySize, 'sha256');
        if ($oaepPadded === false) {
            throw new Exception('OAEP padding failed');
        }

        $encryptedKeyRaw = '';
        $result = openssl_public_encrypt($oaepPadded, $encryptedKeyRaw, $publicKey, OPENSSL_NO_PADDING);

        if (!$result) {
            throw new Exception('RSA encryption failed: ' . openssl_error_string());
        }

        $encryptedKey = base64_encode($encryptedKeyRaw);
        log_message('debug', 'RSA Encrypted Key (base64): ' . $encryptedKey);

        // STEP 6: Final format: Base64(RSA_key) + ":" + Base64(AES_data)
        $final = $encryptedKey . ':' . $encryptedData;
        log_message('debug', 'Final payload: ' . $final);
        log_message('debug', '===== ICEGATE ENCRYPT END =====');

        return ["data" => $final];
    }

    /**
     * Manually applies OAEP padding with the given hash algorithm.
     * Implements: RSA/ECB/OAEPWithSHA-256AndMGF1Padding (Java equivalent).
     *
     * @param string $message   The plaintext bytes to pad (the AES key)
     * @param int    $keyLen    RSA key length in bytes (e.g. 256 for RSA-2048)
     * @param string $hashAlgo  Hash algorithm: 'sha256' (matches Java OAEPWithSHA-256AndMGF1Padding)
     * @return string|false     Padded bytes ready for raw RSA encryption, or false on failure
     */
    private function oaepPad($message, $keyLen, $hashAlgo = 'sha256')
    {
        $hLen = strlen(hash($hashAlgo, '', true)); // 32 bytes for sha256

        $mLen = strlen($message);

        // Check: mLen <= keyLen - 2*hLen - 2
        if ($mLen > $keyLen - 2 * $hLen - 2) {
            log_message('error', 'OAEP: message too long');
            return false;
        }

        // lHash = Hash(L) where L = "" (empty label, same as Java default)
        $lHash = hash($hashAlgo, '', true);

        // PS = zero padding
        $psLen = $keyLen - $mLen - 2 * $hLen - 2;
        $PS = str_repeat("\x00", $psLen);

        // DB = lHash || PS || 0x01 || M
        $DB = $lHash . $PS . "\x01" . $message;

        // seed = random hLen bytes
        $seed = random_bytes($hLen);

        // dbMask = MGF1(seed, keyLen - hLen - 1)
        $dbMask = $this->mgf1($seed, $keyLen - $hLen - 1, $hashAlgo);

        // maskedDB = DB XOR dbMask
        $maskedDB = $DB ^ $dbMask;

        // seedMask = MGF1(maskedDB, hLen)
        $seedMask = $this->mgf1($maskedDB, $hLen, $hashAlgo);

        // maskedSeed = seed XOR seedMask
        $maskedSeed = $seed ^ $seedMask;

        // EM = 0x00 || maskedSeed || maskedDB
        return "\x00" . $maskedSeed . $maskedDB;
    }

    /**
     * MGF1 Mask Generation Function (as defined in PKCS#1 / RFC 3447).
     *
     * @param string $seed     Seed bytes
     * @param int    $mLen     Desired output length in bytes
     * @param string $hashAlgo Hash algorithm
     * @return string          Mask bytes
     */
    private function mgf1($seed, $mLen, $hashAlgo = 'sha256')
    {
        $hLen = strlen(hash($hashAlgo, '', true));
        $T    = '';
        $ceil = (int) ceil($mLen / $hLen);

        for ($i = 0; $i < $ceil; $i++) {
            $C = pack('N', $i); // 4-byte big-endian counter
            $T .= hash($hashAlgo, $seed . $C, true);
        }

        return substr($T, 0, $mLen);
    }

    // =========================================================
    // CURL HELPERS
    // =========================================================
    private function curlPost(string $url, string $body, array $headers): array
    {
        log_message('info', 'cURL POST: ' . $url);

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            log_message('error', 'cURL Error: ' . curl_error($ch));
            return ['success' => false, 'error' => curl_error($ch)];
        }

        return ['success' => true, 'body' => $response];
    }

    private function curlPostMultipart(string $url, array $fields, array $headers): array
    {
        log_message('info', 'cURL Multipart: ' . $url);

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $fields,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            log_message('error', 'cURL Multipart Error: ' . curl_error($ch));
            return ['success' => false, 'error' => curl_error($ch)];
        }

        return ['success' => true, 'body' => $response];
    }

    private function errorResponse(string $message): array
    {
        log_message('error', 'Icegate_lib ERROR: ' . $message);
        return ['success' => false, 'message' => $message];
    }
}