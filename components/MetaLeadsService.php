<?php

namespace app\components;

use Yii;
use yii\db\Exception as DbException;
use yii\web\BadRequestHttpException;

class MetaLeadsService
{
    private const LEAD_STATUS_OPTIONS = ['new', 'contacted', 'qualified', 'unqualified', 'converted', 'lost'];
    private const LEAD_SOURCE_OPTIONS = [
        'website',
        'referral',
        'social_media',
        'email_campaign',
        'cold_call',
        'event',
        'advertisement',
        'other'
    ];

    public static function getSettingsByVerifyToken(?string $verifyToken): ?array
    {
        if (empty($verifyToken)) {
            return null;
        }

        $row = Yii::$app->db->createCommand(
            "SELECT school_id FROM api_settings 
             WHERE setting_key = 'facebook_verify_token' AND setting_value = :token
             LIMIT 1"
        )->bindValue(':token', $verifyToken)->queryOne();

        if (!$row) {
            return null;
        }

        return self::getSettingsForSchool((int) $row['school_id']) ?: null;
    }

    public static function getSettingsByPageId(?string $pageId): ?array
    {
        if (empty($pageId)) {
            return null;
        }

        $row = Yii::$app->db->createCommand(
            "SELECT school_id FROM api_settings 
             WHERE setting_key = 'facebook_page_id' AND setting_value = :pageId
             LIMIT 1"
        )->bindValue(':pageId', $pageId)->queryOne();

        if (!$row) {
            return null;
        }

        $config = self::getSettingsForSchool((int) $row['school_id']);

        if ($config && empty($config['facebook_page_id'])) {
            $config['facebook_page_id'] = $pageId;
        }

        return $config ?: null;
    }

    public static function getSettingsForSchool(int $schoolId): array
    {
        $rows = Yii::$app->db->createCommand(
            "SELECT setting_key, setting_value 
             FROM api_settings 
             WHERE school_id = :school_id AND setting_key LIKE 'facebook_%'"
        )->bindValue(':school_id', $schoolId)->queryAll();

        if (!$rows) {
            return [];
        }

        $config = ['school_id' => $schoolId];
        foreach ($rows as $row) {
            $config[$row['setting_key']] = $row['setting_value'];
        }

        return $config;
    }

    public static function saveSettingsForSchool(int $schoolId, array $settings): void
    {
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            foreach ($settings as $key => $value) {
                $db->createCommand()->delete('api_settings', [
                    'school_id' => $schoolId,
                    'setting_key' => $key,
                ])->execute();

                $db->createCommand()->insert('api_settings', [
                    'school_id' => $schoolId,
                    'setting_key' => $key,
                    'setting_value' => (string) $value,
                ])->execute();
            }

            $transaction->commit();
        } catch (\Throwable $exception) {
            $transaction->rollBack();
            throw $exception;
        }
    }

    public static function getConfigurationDetails(int $schoolId): array
    {
        $config = self::getSettingsForSchool($schoolId);

        $details = [
            'enabled' => !empty($config['facebook_leads_enabled']) && $config['facebook_leads_enabled'] === '1',
            'verify_token' => $config['facebook_verify_token'] ?? '',
            'page_id' => $config['facebook_page_id'] ?? '',
            'app_id' => $config['facebook_app_id'] ?? '',
            'api_version' => $config['facebook_api_version'] ?? 'v19.0',
            'default_lead_status' => $config['facebook_default_lead_status'] ?? '',
            'default_lead_source' => $config['facebook_default_lead_source'] ?? '',
            'default_lead_score' => $config['facebook_default_lead_score'] ?? '',
            'default_assigned_to' => $config['facebook_default_assigned_to'] ?? '',
            'has_app_secret' => !empty($config['facebook_app_secret']),
            'has_access_token' => !empty($config['facebook_access_token']),
            'raw' => $config,
        ];

        $requiredKeys = [
            'facebook_verify_token',
            'facebook_page_id',
            'facebook_app_id',
            'facebook_app_secret',
            'facebook_access_token',
        ];

        $details['missing'] = array_values(array_filter($requiredKeys, static function ($key) use ($config) {
            return empty($config[$key]);
        }));

        return $details;
    }

    public static function verifySignature(string $payload, ?string $signatureHeader, ?string $appSecret): bool
    {
        if (empty($signatureHeader) || empty($appSecret)) {
            return true;
        }

        if (strpos($signatureHeader, 'sha256=') === 0) {
            $signatureHeader = substr($signatureHeader, 7);
        }

        $expected = hash_hmac('sha256', $payload, $appSecret);

        return hash_equals($expected, $signatureHeader);
    }

    public static function processWebhookNotification(string $rawBody, ?string $signatureHeader): array
    {
        if (trim($rawBody) === '') {
            throw new BadRequestHttpException('Empty webhook payload received.');
        }

        $payload = json_decode($rawBody, true);
        if (!is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
            throw new BadRequestHttpException('Webhook payload is not valid JSON.');
        }

        if (!isset($payload['entry']) || !is_array($payload['entry'])) {
            throw new BadRequestHttpException('Webhook payload is missing the entry collection.');
        }

        $processed = [];
        $errors = [];
        $configCache = [];

        foreach ($payload['entry'] as $entryIndex => $entry) {
            $changes = $entry['changes'] ?? [];
            if (!is_array($changes)) {
                $errors[] = sprintf('Entry %d is missing the changes array.', $entryIndex);
                continue;
            }

            foreach ($changes as $changeIndex => $change) {
                if (($change['field'] ?? '') !== 'leadgen') {
                    continue;
                }

                $value = $change['value'] ?? [];
                $leadgenId = $value['leadgen_id'] ?? null;
                $formId = $value['form_id'] ?? null;
                $pageId = $value['page_id'] ?? ($entry['id'] ?? null);

                if (!$leadgenId || !$pageId) {
                    $errors[] = sprintf(
                        'Entry %d change %d missing leadgen_id or page_id.',
                        $entryIndex,
                        $changeIndex
                    );
                    continue;
                }

                if (!array_key_exists($pageId, $configCache)) {
                    $configCache[$pageId] = self::getSettingsByPageId($pageId);
                }

                $config = $configCache[$pageId];

                if (!$config || empty($config['facebook_leads_enabled'])) {
                    $errors[] = sprintf('Meta leads disabled or not configured for page_id %s.', $pageId);
                    continue;
                }

                if (!self::verifySignature($rawBody, $signatureHeader, $config['facebook_app_secret'] ?? null)) {
                    $errors[] = sprintf(
                        'Signature verification failed for school_id=%s, leadgen_id=%s.',
                        $config['school_id'],
                        $leadgenId
                    );
                    continue;
                }

                $leadDetails = self::fetchLead($leadgenId, $config);
                if (!$leadDetails['success']) {
                    $errors[] = sprintf(
                        'Failed to fetch lead %s for school_id=%s: %s',
                        $leadgenId,
                        $config['school_id'],
                        $leadDetails['error']
                    );
                    continue;
                }

                $payloadSnapshot = [
                    'lead' => $leadDetails['data'],
                    'webhook_change' => $value,
                    'received_at' => time(),
                ];

                $payloadJson = json_encode($payloadSnapshot, JSON_UNESCAPED_UNICODE);
                if ($payloadJson === false) {
                    $payloadJson = json_encode($payloadSnapshot);
                }
                if ($payloadJson === false) {
                    $payloadJson = null;
                }

                try {
                    $leadId = self::importLead(
                        $leadDetails['data'],
                        $leadgenId,
                        $formId,
                        $config,
                        $payloadJson
                    );

                    $processed[] = [
                        'leadgen_id' => $leadgenId,
                        'crm_lead_id' => $leadId,
                        'school_id' => $config['school_id'],
                        'status' => $leadId ? 'created' : 'duplicate',
                    ];
                } catch (\Throwable $throwable) {
                    Yii::error(
                        sprintf(
                            'Error creating CRM lead for school_id=%s, leadgen_id=%s: %s',
                            $config['school_id'],
                            $leadgenId,
                            $throwable->getMessage()
                        ),
                        __METHOD__
                    );

                    $errors[] = sprintf(
                        'Error creating CRM lead for leadgen_id %s: %s',
                        $leadgenId,
                        $throwable->getMessage()
                    );
                }
            }
        }

        if (!empty($errors) && empty($processed)) {
            Yii::warning(
                'Meta webhook processed without creating leads: ' . implode(' | ', $errors),
                __METHOD__
            );
        }

        return [
            'success' => empty($errors),
            'processed' => $processed,
            'errors' => $errors,
        ];
    }

    public static function fetchLead(string $leadgenId, array $config): array
    {
        $accessToken = $config['facebook_access_token'] ?? '';
        $appSecret = $config['facebook_app_secret'] ?? '';
        $apiVersion = $config['facebook_api_version'] ?? 'v19.0';

        if (empty($accessToken)) {
            return [
                'success' => false,
                'error' => 'Missing access token'
            ];
        }

        $query = [
            'fields' => 'field_data,created_time,ad_id,adset_id,campaign_id',
            'access_token' => $accessToken,
        ];

        if (!empty($appSecret)) {
            $query['appsecret_proof'] = hash_hmac('sha256', $accessToken, $appSecret);
        }

        $url = sprintf(
            'https://graph.facebook.com/%s/%s?%s',
            $apiVersion,
            $leadgenId,
            http_build_query($query)
        );

        $response = self::callGraphApi($url);

        if ($response['success']) {
            return [
                'success' => true,
                'data' => $response['data']
            ];
        }

        return $response;
    }

    public static function syncRecentLeads(array $config, int $limitPerForm = 25): array
    {
        $pageId = $config['facebook_page_id'] ?? '';
        $accessToken = $config['facebook_access_token'] ?? '';

        if (empty($pageId) || empty($accessToken)) {
            return [
                'success' => false,
                'message' => 'Missing Facebook Page ID or access token.',
                'summary' => []
            ];
        }

        $apiVersion = $config['facebook_api_version'] ?? 'v19.0';
        $appSecret = $config['facebook_app_secret'] ?? '';

        $params = [
            'fields' => 'id,name',
            'limit' => $limitPerForm,
            'access_token' => $accessToken,
        ];

        if (!empty($appSecret)) {
            $params['appsecret_proof'] = hash_hmac('sha256', $accessToken, $appSecret);
        }

        $formsUrl = sprintf(
            'https://graph.facebook.com/%s/%s/leadgen_forms?%s',
            $apiVersion,
            $pageId,
            http_build_query($params)
        );

        $formsResponse = self::callGraphApi($formsUrl);

        if (!$formsResponse['success']) {
            return [
                'success' => false,
                'message' => 'Failed to fetch lead forms: ' . $formsResponse['error'],
                'summary' => []
            ];
        }

        $forms = $formsResponse['data']['data'] ?? [];
        $summary = [
            'forms_processed' => count($forms),
            'leads_fetched' => 0,
            'leads_created' => 0,
            'duplicates' => 0,
            'errors' => []
        ];

        foreach ($forms as $form) {
            $formId = $form['id'] ?? null;
            if (!$formId) {
                continue;
            }

            $leadParams = [
                'limit' => $limitPerForm,
                'fields' => 'id,created_time,field_data',
                'access_token' => $accessToken,
            ];

            if (!empty($appSecret)) {
                $leadParams['appsecret_proof'] = hash_hmac('sha256', $accessToken, $appSecret);
            }

            $leadsUrl = sprintf(
                'https://graph.facebook.com/%s/%s/leads?%s',
                $apiVersion,
                $formId,
                http_build_query($leadParams)
            );

            $leadsResponse = self::callGraphApi($leadsUrl);

            if (!$leadsResponse['success']) {
                $summary['errors'][] = sprintf(
                    'Form %s: %s',
                    $formId,
                    $leadsResponse['error']
                );
                continue;
            }

            $leads = $leadsResponse['data']['data'] ?? [];
            foreach ($leads as $lead) {
                $summary['leads_fetched']++;
                $leadgenId = $lead['id'] ?? null;

                if (!$leadgenId) {
                    continue;
                }

                $leadDetails = [
                    'field_data' => $lead['field_data'] ?? [],
                    'created_time' => $lead['created_time'] ?? null,
                    'ad_id' => $lead['ad_id'] ?? null,
                    'adset_id' => $lead['adset_id'] ?? null,
                    'campaign_id' => $lead['campaign_id'] ?? null,
                ];

                $payloadSnapshot = [
                    'lead' => $leadDetails,
                    'source' => 'manual_sync',
                    'form_id' => $formId,
                    'received_at' => time(),
                ];

                $payloadJson = json_encode($payloadSnapshot, JSON_UNESCAPED_UNICODE);
                if ($payloadJson === false) {
                    $payloadJson = null;
                }

                try {
                    $leadId = self::importLead($leadDetails, $leadgenId, $formId, $config, $payloadJson);
                    if ($leadId) {
                        $summary['leads_created']++;
                    } else {
                        $summary['duplicates']++;
                    }
                } catch (\Throwable $exception) {
                    $summary['errors'][] = sprintf(
                        'Lead %s: %s',
                        $leadgenId,
                        $exception->getMessage()
                    );
                }
            }
        }

        return [
            'success' => true,
            'message' => 'Meta leads sync completed.',
            'summary' => $summary
        ];
    }

    public static function importLead(
        array $leadDetails,
        string $leadgenId,
        ?string $formId,
        array $config,
        ?string $payloadJson = null
    ): ?int {
        $schoolId = (int) ($config['school_id'] ?? 0);
        if (!$schoolId) {
            throw new BadRequestHttpException('Missing school context for Meta lead import.');
        }

        $fieldData = $leadDetails['field_data'] ?? [];
        $parsedFields = self::parseLeadFieldData($fieldData);

        $firstName = $parsedFields['first_name'] ?? null;
        $lastName = $parsedFields['last_name'] ?? null;
        $fullName = $parsedFields['full_name'] ?? null;

        if (!$firstName && $fullName) {
            [$firstName, $lastName] = self::splitFullName($fullName);
        }

        if (!$firstName) {
            $firstName = $fullName ?? 'Facebook Lead';
        }

        $leadSource = $config['facebook_default_lead_source'] ?? 'social_media';
        if (!in_array($leadSource, self::LEAD_SOURCE_OPTIONS, true)) {
            $leadSource = 'social_media';
        }

        $leadStatus = $config['facebook_default_lead_status'] ?? 'new';
        if (!in_array($leadStatus, self::LEAD_STATUS_OPTIONS, true)) {
            $leadStatus = 'new';
        }

        $leadScore = (int) ($config['facebook_default_lead_score'] ?? 0);
        $assignedTo = !empty($config['facebook_default_assigned_to'])
            ? (int) $config['facebook_default_assigned_to']
            : null;

        $notes = self::buildNotesFromFieldData($fieldData);
        if (!empty($config['facebook_notes_template'])) {
            $template = trim((string) $config['facebook_notes_template']);
            if ($template !== '') {
                $notes = trim($template . "\n\n" . ($notes ?? ''));
            }
        }
        $notes = $notes !== null && $notes !== '' ? $notes : null;

        $descriptionParts = ['Captured from Meta Lead Ads'];
        if ($formId) {
            $descriptionParts[] = "Form ID: {$formId}";
        }

        if (!empty($leadDetails['created_time'])) {
            $createdTime = $leadDetails['created_time'];
            if (!is_numeric($createdTime)) {
                $timestamp = strtotime($createdTime);
            } else {
                $timestamp = (int) $createdTime;
            }

            if ($timestamp > 0) {
                $descriptionParts[] = "Lead Created: " . date('Y-m-d H:i:s', $timestamp);
            }
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            Yii::$app->db->createCommand()->insert('crm_leads', [
                'lead_code' => self::generateLeadCode(),
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $parsedFields['email'] ?? null,
                'phone' => $parsedFields['phone'] ?? null,
                'company_name' => $parsedFields['company_name'] ?? null,
                'job_title' => $parsedFields['job_title'] ?? null,
                'lead_source' => $leadSource,
                'lead_status' => $leadStatus,
                'lead_score' => $leadScore,
                'industry' => $parsedFields['industry'] ?? null,
                'country' => $parsedFields['country'] ?? null,
                'state' => $parsedFields['state'] ?? null,
                'city' => $parsedFields['city'] ?? null,
                'address' => $parsedFields['address'] ?? null,
                'zip_code' => $parsedFields['postal_code'] ?? null,
                'website' => $parsedFields['website'] ?? null,
                'description' => implode(' | ', $descriptionParts),
                'notes' => $notes,
                'assigned_to' => $assignedTo,
                'school_id' => $schoolId,
                'external_source' => 'facebook_lead_ads',
                'external_id' => $leadgenId,
                'external_payload' => $payloadJson,
            ])->execute();

            $leadId = (int) Yii::$app->db->getLastInsertID();

            Yii::$app->Component->Activitylog(
                sprintf('Imported Meta lead %s', $leadgenId),
                'create',
                $leadId,
                'crm_leads',
                [
                    'leadgen_id' => $leadgenId,
                    'form_id' => $formId,
                    'page_id' => $config['facebook_page_id'] ?? null,
                    'school_id' => $schoolId,
                ]
            );

            $transaction->commit();

            return $leadId;
        } catch (DbException $dbException) {
            $transaction->rollBack();

            if (
                stripos($dbException->getMessage(), 'idx_crm_leads_external_source_id') !== false ||
                stripos($dbException->getMessage(), 'Duplicate entry') !== false
            ) {
                Yii::info(
                    sprintf(
                        'Duplicate Meta lead ignored (leadgen_id=%s, school_id=%s)',
                        $leadgenId,
                        $schoolId
                    ),
                    __METHOD__
                );

                return null;
            }

            throw $dbException;
        } catch (\Throwable $throwable) {
            $transaction->rollBack();
            throw $throwable;
        }
    }

    private static function callGraphApi(string $url): array
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            return [
                'success' => false,
                'error' => sprintf('cURL error: %s', $curlError ?: 'Unknown error'),
            ];
        }

        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'error' => 'Invalid JSON response received from Facebook Graph API.'
            ];
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'success' => true,
                'data' => $data
            ];
        }

        $errorMessage = $data['error']['message'] ?? $response;

        return [
            'success' => false,
            'error' => sprintf('HTTP %d: %s', $httpCode, $errorMessage),
        ];
    }

    private static function parseLeadFieldData(array $fieldData): array
    {
        $parsed = [
            'custom_fields' => [],
        ];

        foreach ($fieldData as $field) {
            $name = $field['name'] ?? '';
            $values = $field['values'] ?? [];
            $value = is_array($values) ? (string) ($values[0] ?? '') : (string) $values;

            if ($value === '') {
                continue;
            }

            switch ($name) {
                case 'full_name':
                case 'name':
                    $parsed['full_name'] = $value;
                    break;
                case 'first_name':
                    $parsed['first_name'] = $value;
                    break;
                case 'last_name':
                    $parsed['last_name'] = $value;
                    break;
                case 'email':
                case 'email_address':
                    $parsed['email'] = $value;
                    break;
                case 'phone_number':
                case 'phone':
                case 'mobile_phone':
                    $parsed['phone'] = $value;
                    break;
                case 'company':
                case 'company_name':
                    $parsed['company_name'] = $value;
                    break;
                case 'job_title':
                    $parsed['job_title'] = $value;
                    break;
                case 'city':
                    $parsed['city'] = $value;
                    break;
                case 'state':
                case 'state_province':
                    $parsed['state'] = $value;
                    break;
                case 'country':
                    $parsed['country'] = $value;
                    break;
                case 'zip_code':
                case 'postal_code':
                    $parsed['postal_code'] = $value;
                    break;
                case 'address':
                    $parsed['address'] = $value;
                    break;
                case 'website':
                    $parsed['website'] = $value;
                    break;
                case 'industry':
                    $parsed['industry'] = $value;
                    break;
                default:
                    $parsed['custom_fields'][$name] = $value;
                    break;
            }
        }

        return $parsed;
    }

    private static function buildNotesFromFieldData(array $fieldData): ?string
    {
        if (empty($fieldData)) {
            return null;
        }

        $lines = [];
        foreach ($fieldData as $field) {
            $label = $field['name'] ?? 'unknown';
            $values = $field['values'] ?? [];
            $valueString = is_array($values) ? implode(', ', $values) : (string) $values;

            $lines[] = sprintf(
                '%s: %s',
                ucwords(str_replace('_', ' ', $label)),
                $valueString
            );
        }

        return implode("\n", $lines);
    }

    private static function splitFullName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName), 2);

        $first = $parts[0] ?? $fullName;
        $last = $parts[1] ?? null;

        return [$first, $last];
    }

    private static function generateLeadCode(): string
    {
        do {
            $code = sprintf('LEAD-%s-%04d', date('Ymd'), mt_rand(0, 9999));
            $exists = Yii::$app->db->createCommand(
                "SELECT COUNT(*) FROM crm_leads WHERE lead_code = :code"
            )->bindValue(':code', $code)->queryScalar();
        } while ($exists);

        return $code;
    }
}
