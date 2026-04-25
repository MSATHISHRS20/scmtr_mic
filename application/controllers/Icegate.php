<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Icegate.php
 * Place in: application/controllers/Icegate.php
 */
class Icegate extends CI_Controller
{
    private $icegateId     = 'INMAA1SLP1';
    private $password      = 'Sattva@1234';
    private $senderId      = 'INMAA1SLP1';
    private $table         = 'stuffingreport';
    private $jsonFileColumn = 'json_signed_path';

    public function __construct()
    {
        parent::__construct();
        $this->load->library('Icegate_lib');
        $this->load->library('session');
        $this->load->database();
        log_message('info', 'Icegate controller initialized');
    }

    // =========================================================================
    //  SUBMIT FILE
    //  POST /icegate/submitWithFile
    //  form-data: file=<file>, record_id=<id>
    // =========================================================================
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

        // ================= FILE NAME =================
        $originalName = $_FILES['file']['name'];

        $parts = explode('_', $originalName);

        if (count($parts) < 6) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Invalid file name format'
            ], 400);
        }

        $fileEvent = strtoupper($parts[2]);

        $validEvents = ['SF', 'ST', 'SFCN', 'DP', 'ASR'];

        if (!in_array($fileEvent, $validEvents)) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Invalid reportingEvent in file name'
            ], 400);
        }

        // CHECK FILE TYPE (DEC / DECSigned)
        if (strpos($originalName, '_DEC') === false && strpos($originalName, '_DECSigned') === false) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Invalid file type (must be DEC or DECSigned)'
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

        // ================= READ JSON =================
        $json = file_get_contents($filePath);
        $data = json_decode($json, true);

        if (!$data) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Invalid JSON format'
            ], 400);
        }

        $jsonEvent = $data['headerField']['reportingEvent'] ?? '';

        if (empty($jsonEvent)) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'reportingEvent missing in JSON'
            ], 400);
        }

        // ================= jobNo path per event =================
        if ($jsonEvent === 'SFCN') {
            $jobNo = $data['master']['declaration']['jobNo'] ?? '';  // ✅ correct key
        } elseif ($jsonEvent === 'DP') {
            $jobNo = $data['master']['declaration']['jobNo'] ?? '';
        } elseif ($jsonEvent === 'ASR') {
            $jobNo = $data['master']['declaration']['jobNo'] ?? '';
        } else {
            // SF, ST
            $jobNo = $data['master']['declaration']['jobNo'] ?? '';
        }

        if (empty($jobNo)) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'jobNo missing in JSON'
            ], 400);
        }

        // MATCH FILE vs JSON EVENT
        if ($fileEvent !== $jsonEvent) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Mismatch: File name event and JSON event not same'
            ], 400);
        }

        // ================= DB CHECK (fetch by recordId first) =================
        if ($jsonEvent === 'DP') {

            $exists = $this->db->where('dp_job_no', $jobNo)
                ->where('dp_reportingEvent', $jsonEvent)
                ->get('dp_report')
                ->row_array();

            // 🔥 Fetch the actual record by recordId to compare jobNo
            $recordRow = $this->db->where('manifesto_container_id', $recordId)
                ->get('dp_report')
                ->row_array();

            $dbJobNo = $recordRow['dp_job_no'] ?? '';
            $table   = 'dp_report';
        } elseif ($jsonEvent === 'ASR') {

            $exists = $this->db->where('asr_job_no', $jobNo)
                ->where('asr_reportingEvent', $jsonEvent)
                ->get('asr_report')
                ->row_array();

            // 🔥 Fetch the actual record by recordId to compare jobNo
            $recordRow = $this->db->where('manifesto_container_id', $recordId)
                ->get('asr_report')
                ->row_array();

            $dbJobNo = $recordRow['asr_job_no'] ?? '';
            $table   = 'asr_report';
        } else {

            // SF, ST, SFCN
            $exists = $this->db->where('jobNo', $jobNo)
                ->where('reportingEvent', $jsonEvent)
                ->get('stuffingreport')
                ->row_array();

            // 🔥 Fetch the actual record by recordId to compare jobNo
            $recordRow = $this->db->where('manifesto_container_id', $recordId)
                ->get('stuffingreport')
                ->row_array();

            $dbJobNo = $recordRow['jobNo'] ?? '';
            $table   = 'stuffingreport';
        }

        if (!$exists) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Record not found in DB'
            ], 400);
        }

        // ================= 🔥 JOB NO MISMATCH CHECK =================
        // File's jobNo must match the record's jobNo in DB
        if ((string)$jobNo !== (string)$dbJobNo) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Wrong file uploaded! File jobNo (' . $jobNo . ') does not match selected record jobNo (' . $dbJobNo . ')'
            ], 400);
        }
        // ================= END JOB NO MISMATCH CHECK =================

        // ================= 🔥 DUPLICATE SUBMISSION CHECK =================
        if (!empty($exists['icegate_unique_id'])) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Already submitted to ICEGATE. UniqueId: ' . $exists['icegate_unique_id']
            ], 400);
        }
        // ================= END DUPLICATE CHECK =================

        // ================= TOKEN =================
        $auth = $this->icegate_lib->getToken($this->icegateId, $this->password);

        log_message('error', 'TOKEN RESPONSE: ' . json_encode($auth));

        if (empty($auth['success'])) {
            return $this->jsonResponse([
                'status'  => 'FAILED',
                'message' => 'Token failed: ' . ($auth['message'] ?? 'Unknown error')
            ], 401);
        }

        $token = $auth['accessToken'];

        // ================= ICEGATE API =================
        $ch = curl_init();

        $postFields = [
            'file' => new CURLFile($filePath, 'application/json', $originalName)
        ];

        curl_setopt_array($ch, [
            CURLOPT_URL            => "https://apiwso2uat.icegate.gov.in/uploadFile/1.0/api/inbound/uploadFile",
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

        // ================= STORE SUCCESS =================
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
        return $this->jsonResponse([
            'status'  => 'FAILED',
            'message' => $result['errorMessage'] ?? 'Upload failed'
        ], 400);
    }

    // =========================================================================
    //  GET ACK BY UNIQUE ID
    //  POST /icegate/getAckByUniqueId
    //  Body (JSON or form-data): { "uniqueId": "...", "record_id": 123 }
    //
    //  FIX: Accept both 'uniqueId' and 'unique_id' POST keys
    //       Accept both form-data and raw JSON body
    // =========================================================================
    public function getAckByUniqueId()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(['status' => 'FAILED', 'message' => 'POST required'], 405);
        }

        $recordId = $this->input->post('record_id');
        $uniqueId = $this->input->post('uniqueId');

        if (empty($uniqueId)) {
            return $this->jsonResponse(['status' => 'FAILED', 'message' => 'uniqueId is required'], 400);
        }

        // ================= TOKEN =================
        $auth = $this->icegate_lib->getToken($this->icegateId, $this->password);

        log_message('error', 'ACK TOKEN RESPONSE: ' . json_encode($auth));

        if (empty($auth['success'])) {
            return $this->jsonResponse(['status' => 'FAILED', 'message' => 'Token failed: ' . ($auth['message'] ?? 'Unknown error')], 401);
        }

        $token = $auth['accessToken'];

        // ================= BUILD REQUEST BODY =================
        $requestBody = json_encode([
            'senderId' => $this->icegateId,
            'uniqueId' => $uniqueId
        ]);

        log_message('error', 'ACK REQUEST BODY: ' . $requestBody);

        // ================= ICEGATE ACK API =================
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => "https://apiwso2uat.icegate.gov.in/uploadFile/1.0/api/outbound/getAck",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $requestBody,
            CURLOPT_HTTPHEADER     => [
                'token: ' . $token,
                'ncodeflag: true',
                'Content-Type: application/json',
                'Content-Length: ' . strlen($requestBody)
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);

        curl_close($ch);

        log_message('error', 'ACK RAW RESPONSE (HTTP ' . $httpCode . '): ' . $response);

        if ($curlErr) {
            return $this->jsonResponse(['status' => 'FAILED', 'message' => 'cURL error: ' . $curlErr], 500);
        }

        if (empty($response)) {
            return $this->jsonResponse(['status' => 'FAILED', 'message' => 'Empty response from ICEGATE'], 400);
        }

        // ================= PARSE MULTIPART RESPONSE =================
        preg_match('/--([a-zA-Z0-9_\-]+)/', $response, $boundaryMatch);
        $boundary = $boundaryMatch[1] ?? null;

        $metaData    = null;
        $ackFileJson = null;
        $ackFileName = null;

        if ($boundary) {

            $parts = explode('--' . $boundary, $response);

            foreach ($parts as $part) {

                $part = trim($part);
                if (empty($part) || $part === '--') continue;

                // Separate headers and body
                $bodyStart = strpos($part, "\r\n\r\n");
                $bodyOffset = 4;
                if ($bodyStart === false) {
                    $bodyStart  = strpos($part, "\n\n");
                    $bodyOffset = 2;
                }
                if ($bodyStart === false) continue;

                $headers = substr($part, 0, $bodyStart);
                $body    = trim(substr($part, $bodyStart + $bodyOffset));

                // 🔥 File part — has filename in Content-Disposition
                if (stripos($headers, 'filename=') !== false) {
                    preg_match('/filename="([^"]+)"/', $headers, $fnMatch);
                    $ackFileName = $fnMatch[1] ?? ('ACK_' . $uniqueId . '.json');
                    $ackFileJson = $body;
                    log_message('error', 'ACK FILE PART FOUND: ' . $ackFileName);
                } else {
                    // Meta part
                    $decoded = json_decode($body, true);
                    if ($decoded) {
                        $metaData = $decoded;
                        log_message('error', 'ACK META PART: ' . json_encode($metaData));
                    }
                }
            }
        }

        // ================= HANDLE "No data found" =================
        if ($metaData && !empty($metaData['responseDesc'])) {
            $responseDesc = trim($metaData['responseDesc']);

            if (stripos($responseDesc, 'No data found') !== false) {
                return $this->jsonResponse([
                    'status'  => 'PENDING',
                    'message' => 'ACK not ready yet. Please wait 2-3 minutes and try again.'
                ], 200);
            }
        }

        // ================= SAVE ACK FILE & UPDATE DB =================
        if ($ackFileJson && $ackFileName) {

            // Save ACK file
            $ackDir = FCPATH . 'uploads/icegate_acks/';
            if (!is_dir($ackDir)) {
                mkdir($ackDir, 0777, true);
            }

            file_put_contents($ackDir . $ackFileName, $ackFileJson);
            log_message('error', 'ACK FILE SAVED: ' . $ackDir . $ackFileName);

            // Parse ACK file for error code and message
            $ackData        = json_decode($ackFileJson, true);
            $ackCode        = $ackData['master']['declaration']['errorCode'][0]['errorCode']    ?? '';
            $ackMessage     = $ackData['master']['declaration']['errorCode'][0]['errorMessage'] ?? '';
            $responseDesc   = $metaData['responseDesc'] ?? '';

            log_message('error', 'ACK CODE: ' . $ackCode . ' | MESSAGE: ' . $ackMessage);

            // ================= 🔥 UPDATE DB with correct column names =================
            $updateData = [
                'icegate_ack_status'    => $ackCode,
                'icegate_response_desc' => $ackMessage ?: $responseDesc,
                'icegate_ack_file'      => $ackFileName,
                'icegate_ack_received'  => date('Y-m-d H:i:s')
            ];

            $sfRow = $this->db->where('manifesto_container_id', $recordId)
                ->get('stuffingreport')
                ->row_array();

            if ($sfRow) {
                $this->db->update('stuffingreport', $updateData, ['manifesto_container_id' => $recordId]);
            } else {
                $dpRow = $this->db->where('manifesto_container_id', $recordId)
                    ->get('dp_report')
                    ->row_array();

                if ($dpRow) {
                    $this->db->update('dp_report', $updateData, ['manifesto_container_id' => $recordId]);
                } else {
                    $this->db->update('asr_report', $updateData, ['manifesto_container_id' => $recordId]);
                }
            }

            return $this->jsonResponse([
                'status'      => 'SUCCESS',
                'message'     => $responseDesc,
                'ackCode'     => $ackCode,
                'ackMessage'  => $ackMessage,
                'ackFile'     => $ackFileName,
                'ackFileUrl'  => base_url('uploads/icegate_acks/' . $ackFileName)
            ]);
        }

        // ================= PENDING — no file yet =================
        if ($metaData) {
            return $this->jsonResponse([
                'status'  => 'PENDING',
                'message' => $metaData['responseDesc'] ?? 'File still being processed. Try again.'
            ], 200);
        }

        return $this->jsonResponse([
            'status'  => 'FAILED',
            'message' => 'Could not parse ACK response.'
        ], 400);
    }

    // =========================================================================
    //  GET TOKEN (manual test endpoint)
    //  GET /icegate/getToken
    // =========================================================================
    public function getToken()
    {
        $result = $this->icegate_lib->getToken($this->icegateId, $this->password);

        if (!empty($result['success'])) {
            $this->session->set_userdata([
                'icegate_token'     => $result['accessToken'],
                'icegate_token_exp' => $result['tokenExpiresIn'],
            ]);
            log_message('info', 'Icegate:getToken - SUCCESS. Expires: ' . $result['tokenExpiresIn']);
            return $this->jsonResponse([
                'status'        => 'SUCCESS',
                'accessToken'   => $result['accessToken'],
                'tokenExpiresIn' => $result['tokenExpiresIn'],
                'message'       => $result['message'],
            ]);
        }

        log_message('error', 'Icegate:getToken - FAILED: ' . ($result['message'] ?? 'Unknown'));
        return $this->jsonResponse(['status' => 'FAILED', 'message' => $result['message'] ?? 'Failed'], 400);
    }

    // =========================================================================
    //  CERT TOOLS
    // =========================================================================
    public function testCert()
    {
        $certPath = APPPATH . 'certs/icegate_public.pem';
        $cert = @file_get_contents($certPath);
        if (!$cert) die('Not found: ' . $certPath);
        $key = openssl_get_publickey($cert);
        if (!$key) die('Key error: ' . openssl_error_string());
        $d = openssl_pkey_get_details($key);
        echo 'Certificate OK. RSA ' . $d['bits'] . '-bit.';
    }

    public function convertCert()
    {
        $der = @file_get_contents(APPPATH . 'certs/icegate_public.cer');
        if (!$der) die('Cannot read .cer');
        $pem = "-----BEGIN CERTIFICATE-----\n" . chunk_split(base64_encode($der), 64, "\n") . "-----END CERTIFICATE-----\n";
        if (file_put_contents(APPPATH . 'certs/icegate_public.pem', $pem) === false) die('Cannot write .pem');
        echo 'PEM created.';
    }

    public function index()
    {
        $this->load->view('icegate/submit');
    }

    // =========================================================================
    //  PRIVATE HELPERS
    // =========================================================================

    /**
     * DB existence check by reportingEvent.
     * Returns [row_array|null, table_name]
     */
    private function dbCheckByEvent($event, $jobNo): array
    {
        if ($event === 'DP') {
            $row = $this->db->where('dp_job_no', $jobNo)
                ->where('dp_reportingEvent', $event)
                ->get('dp_report')->row_array();
            return [$row, 'dp_report'];
        }

        if ($event === 'ASR') {
            $row = $this->db->where('asr_job_no', $jobNo)
                ->where('asr_reportingEvent', $event)
                ->get('asr_report')->row_array();
            return [$row, 'asr_report'];
        }

        // SF / ST / SFCN
        $row = $this->db->where('jobNo', $jobNo)
            ->where('reportingEvent', $event)
            ->get('stuffingreport')->row_array();
        return [$row, 'stuffingreport'];
    }

    /**
     * Map reportingEvent string to DB table name.
     */
    private function tableByEvent($event): string
    {
        if ($event === 'DP')  return 'dp_report';
        if ($event === 'ASR') return 'asr_report';
        return 'stuffingreport';
    }

    /**
     * Return a valid token — reuse session token if still fresh, else fetch new.
     */
    private function getValidToken(): ?string
    {
        $token    = $this->session->userdata('icegate_token');
        $tokenExp = $this->session->userdata('icegate_token_exp');

        if ($token && $tokenExp) {
            $expiry = strtotime($tokenExp);
            if ($expiry && $expiry > (time() + 60)) {
                log_message('info', 'Icegate:getValidToken - Reusing session token');
                return $token;
            }
        }

        log_message('info', 'Icegate:getValidToken - Fetching fresh token');
        $auth = $this->icegate_lib->getToken($this->icegateId, $this->password);

        if (!empty($auth['success'])) {
            $this->session->set_userdata([
                'icegate_token'     => $auth['accessToken'],
                'icegate_token_exp' => $auth['tokenExpiresIn'],
            ]);
            log_message('info', 'Icegate:getValidToken - New token stored. Expires: ' . $auth['tokenExpiresIn']);
            return $auth['accessToken'];
        }

        log_message('error', 'Icegate:getValidToken - Failed: ' . ($auth['message'] ?? 'Unknown'));
        return null;
    }

    private function jsonResponse(array $data, int $code = 200): void
    {
        log_message('debug', 'Icegate:jsonResponse HTTP ' . $code . ': ' . json_encode($data));
        $this->output
            ->set_status_header($code)
            ->set_content_type('application/json')
            ->set_output(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
