<?php

namespace app\controllers;

use Yii;
use app\components\MetaLeadsService;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\MethodNotAllowedHttpException;
use yii\web\Response;

/**
 * Handles incoming webhook callbacks from external providers.
 *
 * Currently supports Meta (Facebook) Lead Ads webhook for CRM lead capture.
 */
class WebhookController extends Controller
{

    /**
     * Disable CSRF validation for webhook endpoints.
     */
    public $enableCsrfValidation = false;

    /**
     * Ensure CSRF validation stays disabled for all actions.
     */
    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    /**
     * Entry point for Meta (Facebook) Lead Ads webhook.
     *
     * GET requests are used by Meta for verification.
     * POST requests contain actual lead payloads.
     *
     * @return array|string
     * @throws MethodNotAllowedHttpException
     */
    public function actionMetaLeads()
    {
        $request = Yii::$app->request;

        if ($request->isGet) {
            return $this->handleMetaVerification();
        }

        if ($request->isPost) {
            return $this->handleMetaLeadPayload();
        }

        throw new MethodNotAllowedHttpException('Only GET and POST methods are supported.');
    }

    /**
     * Handle webhook verification challenge from Meta.
     *
     * @return string
     * @throws ForbiddenHttpException
     */
    private function handleMetaVerification(): string
    {
        $request = Yii::$app->request;

        $mode = $request->get('hub_mode') ?? $request->get('hub.mode');
        $verifyToken = $request->get('hub_verify_token') ?? $request->get('hub.verify_token');
        $challenge = $request->get('hub_challenge') ?? $request->get('hub.challenge');

        if ($mode !== 'subscribe' || empty($challenge) || empty($verifyToken)) {
            throw new ForbiddenHttpException('Invalid webhook verification request.');
        }

        $config = MetaLeadsService::getSettingsByVerifyToken($verifyToken);

        if (!$config || empty($config['facebook_leads_enabled'])) {
            throw new ForbiddenHttpException('Verification token not recognized or integration disabled.');
        }

        Yii::info(
            sprintf('Meta webhook verified for school_id=%s', $config['school_id']),
            __METHOD__
        );

        Yii::$app->response->format = Response::FORMAT_RAW;
        return $challenge ?? '';
    }

    /**
     * Process POST payload containing lead notifications from Meta.
     *
     * @return array
     * @throws BadRequestHttpException
     */
    private function handleMetaLeadPayload(): array
    {
        $rawBody = Yii::$app->request->getRawBody();

        if (empty($rawBody)) {
            throw new BadRequestHttpException('Empty webhook payload.');
        }

        $payload = json_decode($rawBody, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new BadRequestHttpException('Invalid JSON payload received from Meta.');
        }

        if (!isset($payload['entry']) || !is_array($payload['entry'])) {
            throw new BadRequestHttpException('Malformed webhook payload: missing entry data.');
        }

        $signature = Yii::$app->request->headers->get('X-Hub-Signature-256');
        $processedLeads = [];
        $errors = [];
        $configCache = [];

        foreach ($payload['entry'] as $entryIndex => $entry) {
            $changes = $entry['changes'] ?? [];
            if (!is_array($changes)) {
                $errors[] = sprintf('Entry %d missing changes array.', $entryIndex);
                continue;
            }

            foreach ($changes as $changeIndex => $change) {
                $field = $change['field'] ?? '';
                if ($field !== 'leadgen') {
                    continue; // Ignore unrelated change types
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

                if (array_key_exists($pageId, $configCache)) {
                    $config = $configCache[$pageId];
                } else {
                    $config = MetaLeadsService::getSettingsByPageId($pageId);
                    $configCache[$pageId] = $config;
                }

                if (!$config) {
                    $errors[] = sprintf('No Meta configuration found for page_id %s.', $pageId);
                    continue;
                }

                if (empty($config['facebook_leads_enabled'])) {
                    Yii::warning(
                        sprintf('Meta leads disabled for school_id=%s; skipping lead %s.', $config['school_id'], $leadgenId),
                        __METHOD__
                    );
                    continue;
                }

                if (!MetaLeadsService::verifySignature($rawBody, $signature, $config['facebook_app_secret'] ?? null)) {
                    $errors[] = sprintf(
                        'Signature verification failed for school_id=%s, leadgen_id=%s.',
                        $config['school_id'],
                        $leadgenId
                    );
                    continue;
                }

                if (empty($config['facebook_access_token'])) {
                    $errors[] = sprintf(
                        'Missing access token for school_id=%s; cannot fetch lead %s.',
                        $config['school_id'],
                        $leadgenId
                    );
                    continue;
                }

                $leadDetails = MetaLeadsService::fetchLead($leadgenId, $config);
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
                    $leadId = MetaLeadsService::importLead(
                        $leadDetails['data'],
                        $leadgenId,
                        $formId,
                        $config,
                        $payloadJson
                    );

                    $processedLeads[] = [
                        'leadgen_id' => $leadgenId,
                        'crm_lead_id' => $leadId,
                        'school_id' => $config['school_id'],
                        'status' => $leadId ? 'created' : 'duplicate',
                    ];
                } catch (\Throwable $exception) {
                    Yii::error(
                        sprintf(
                            'Error creating CRM lead for school_id=%s, leadgen_id=%s: %s',
                            $config['school_id'],
                            $leadgenId,
                            $exception->getMessage()
                        ),
                        __METHOD__
                    );

                    $errors[] = sprintf(
                        'Error creating CRM lead for leadgen_id %s: %s',
                        $leadgenId,
                        $exception->getMessage()
                    );
                }
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        return [
            'success' => empty($errors),
            'processed' => $processedLeads,
            'errors' => $errors,
        ];
    }
}
