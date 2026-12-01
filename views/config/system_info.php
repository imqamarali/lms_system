<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .api-settings-container {
        background: #fff;
    }

    .tabbable.tabs-left .nav-tabs {
        border-bottom: none;
        border-right: 1px solid #ddd;
    }

    .tabbable.tabs-left .nav-tabs>li {
        float: none;
        margin-bottom: 2px;
    }

    .tabbable.tabs-left .nav-tabs>li>a {
        margin-right: 0;
        padding: 12px 15px;
        font-size: 13px;
    }

    .tabbable.tabs-left .nav-tabs>li.active>a {
        border-right-color: transparent;
        background: #f5f5f5;
    }

    .form-group-sm {
        margin-bottom: 15px;
    }

    .form-group-sm label {
        font-weight: 600;
        font-size: 12px;
        margin-bottom: 5px;
        display: block;
    }

    .form-group-sm input,
    .form-group-sm select {
        height: 32px;
        padding: 5px 10px;
        font-size: 12px;
    }

    .form-group-sm small {
        font-size: 11px;
        color: #666;
    }

    .api-section-header {
        background: #f8f9fa;
        padding: 10px 15px;
        margin: -15px -15px 15px;
        border-bottom: 2px solid #667eea;
        font-weight: 600;
        color: #667eea;
    }

    .enable-toggle {
        float: right;
    }

    .btn-save-api {
        background: #667eea;
        color: white;
        padding: 8px 25px;
        border: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-save-api:hover {
        background: #5568d3;
        color: white;
    }

    .btn-test-api {
        background: white;
        color: #667eea;
        padding: 8px 25px;
        border: 1px solid #667eea;
        border-radius: 4px;
        font-size: 13px;
        margin-left: 10px;
    }

    .tab-content {
        /* overflow-y: auto; */
        /* max-height: calc(100vh - 200px); */
        padding: 15px 20px;
    }
</style>

<div class="no-padding" style=" padding: 0px;margin: -26px -40px; ">
    <div class="page-content" id="table">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title">
                    <i class="ace-icon fa fa-plug"></i>
                    API Integrations Management
                </h4>
            </div>

            <div class="widget-body">
                <div class="widget-main no-padding">
                    <form id="apiSettingsForm">
                        <div class="tabbable tabs-left">
                            <ul class="nav nav-tabs" id="apiTabs">
                                <li class="active">
                                    <a data-toggle="tab" href="#stripe-tab">
                                        <i class="fa fa-cc-stripe"></i> Stripe
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#easypaisa-tab">
                                        <i class="fa fa-mobile"></i> EasyPaisa
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#jazzcash-tab">
                                        <i class="fa fa-mobile-phone"></i> JazzCash
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#meezan-tab">
                                        <i class="fa fa-bank"></i> Meezan Bank
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#whatsapp-tab">
                                        <i class="fa fa-whatsapp"></i> WhatsApp
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#facebook-tab">
                                        <i class="fa fa-facebook-square"></i> Meta Leads
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#email-tab">
                                        <i class="fa fa-envelope"></i> Email (SMTP)
                                    </a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#sms-tab">
                                        <i class="fa fa-commenting"></i> SMS
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <!-- Stripe Tab -->
                                <div id="stripe-tab" class="tab-pane active">
                                    <div class="api-section-header">
                                        <i class="fa fa-cc-stripe"></i> Stripe Payment Gateway
                                        <label class="enable-toggle">
                                            <input type="checkbox" name="stripe_enabled"
                                                class="ace ace-switch ace-switch-6">
                                            <span class="lbl"
                                                data-lbl="ON&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OFF"></span>
                                        </label>
                                    </div>

                                    <div class="alert alert-info"
                                        style="margin: 15px 0; padding: 10px; font-size: 12px;">
                                        <i class="fa fa-info-circle"></i> <strong>Test Credentials:</strong> Use the
                                        pre-filled test keys below to enable payment testing immediately.
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Publishable Key <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="text" name="stripe_publishable_key" class="form-control"
                                                    placeholder="pk_test_...">
                                                <small>Starts with pk_test_ or pk_live_</small>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Secret Key <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="password" name="stripe_secret_key" class="form-control"
                                                    placeholder="sk_test_...">
                                                <small>Starts with sk_test_ or sk_live_</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Webhook Secret</label>
                                                <input type="text" name="stripe_webhook_secret" class="form-control"
                                                    placeholder="whsec_...">
                                                <small>For webhook verification</small>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Mode</label>
                                                <select name="stripe_mode" class="form-control">
                                                    <option value="test" selected>Test Mode</option>
                                                    <option value="live">Live Mode</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- EasyPaisa Tab -->
                                <div id="easypaisa-tab" class="tab-pane">
                                    <div class="api-section-header">
                                        <i class="fa fa-mobile"></i> EasyPaisa Payment Gateway
                                        <label class="enable-toggle">
                                            <input type="checkbox" name="easypaisa_enabled"
                                                class="ace ace-switch ace-switch-6">
                                            <span class="lbl"
                                                data-lbl="ON&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OFF"></span>
                                        </label>
                                    </div>

                                    <div class="alert alert-info"
                                        style="margin: 15px 0; padding: 10px; font-size: 12px;">
                                        <i class="fa fa-info-circle"></i> <strong>Test Credentials:</strong> Use these
                                        test credentials to enable EasyPaisa payment testing.
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Store ID <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="text" name="easypaisa_store_id" class="form-control"
                                                    placeholder="Enter Store ID">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>API Key <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="password" name="easypaisa_api_key" class="form-control"
                                                    placeholder="Enter API Key">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Merchant ID <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="text" name="easypaisa_merchant_id" class="form-control"
                                                    placeholder="Enter Merchant ID">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Hash Key <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="password" name="easypaisa_hash_key" class="form-control"
                                                    placeholder="Enter Hash Key">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- JazzCash Tab -->
                                <div id="jazzcash-tab" class="tab-pane">
                                    <div class="api-section-header">
                                        <i class="fa fa-mobile-phone"></i> JazzCash Payment Gateway
                                        <label class="enable-toggle">
                                            <input type="checkbox" name="jazzcash_enabled"
                                                class="ace ace-switch ace-switch-6">
                                            <span class="lbl"
                                                data-lbl="ON&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OFF"></span>
                                        </label>
                                    </div>

                                    <div class="alert alert-info"
                                        style="margin: 15px 0; padding: 10px; font-size: 12px;">
                                        <i class="fa fa-info-circle"></i> <strong>Test Credentials:</strong> Use these
                                        test credentials to enable JazzCash payment testing.
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Merchant ID <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="text" name="jazzcash_merchant_id" class="form-control"
                                                    placeholder="Enter Merchant ID">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Password <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="password" name="jazzcash_password" class="form-control"
                                                    placeholder="Enter Password">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Integrity Salt <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="password" name="jazzcash_integrity_salt"
                                                    class="form-control" placeholder="Enter Integrity Salt">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Return URL</label>
                                                <input type="url" name="jazzcash_return_url" class="form-control"
                                                    placeholder="https://yoursite.com/callback">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Meezan Bank Tab -->
                                <div id="meezan-tab" class="tab-pane">
                                    <div class="api-section-header">
                                        <i class="fa fa-bank"></i> Meezan Bank Payment Gateway
                                        <label class="enable-toggle">
                                            <input type="checkbox" name="meezan_enabled"
                                                class="ace ace-switch ace-switch-6">
                                            <span class="lbl"
                                                data-lbl="ON&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OFF"></span>
                                        </label>
                                    </div>

                                    <div class="alert alert-info"
                                        style="margin: 15px 0; padding: 10px; font-size: 12px;">
                                        <i class="fa fa-info-circle"></i> <strong>Test Credentials:</strong> Use these
                                        test credentials to enable Meezan Bank payment testing.
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Merchant Account <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="text" name="meezan_merchant_account" class="form-control"
                                                    placeholder="Enter Merchant Account">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Merchant Key <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="password" name="meezan_merchant_key" class="form-control"
                                                    placeholder="Enter Merchant Key">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>API Endpoint <span
                                                        class="label label-warning label-sm">TEST</span></label>
                                                <input type="url" name="meezan_api_endpoint" class="form-control"
                                                    placeholder="https://api.meezanbank.com">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Callback URL</label>
                                                <input type="url" name="meezan_callback_url" class="form-control"
                                                    placeholder="https://yoursite.com/callback">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- WhatsApp Tab -->
                                <div id="whatsapp-tab" class="tab-pane">
                                    <div class="api-section-header">
                                        <i class="fa fa-whatsapp"></i> WhatsApp Business API
                                        <label class="enable-toggle">
                                            <input type="checkbox" name="whatsapp_enabled"
                                                class="ace ace-switch ace-switch-6">
                                            <span class="lbl"
                                                data-lbl="ON&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OFF"></span>
                                        </label>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>API URL</label>
                                                <input type="url" name="whatsapp_api_url" class="form-control"
                                                    placeholder="https://api.net.pk/dashboard/">
                                                <small>Base URL for WhatsApp API</small>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>API Key / Secret</label>
                                                <input type="password" name="whatsapp_api_key" class="form-control"
                                                    placeholder="Enter API Key">
                                                <small>Your authentication key</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>WhatsApp Account Number <span
                                                        style="color: red;">*</span></label>
                                                <input type="text" name="whatsapp_phone_id" class="form-control"
                                                    placeholder="923001234567">
                                                <small>Your WhatsApp number (e.g., 923001234567)</small>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Business Account ID (Optional)</label>
                                                <input type="text" name="whatsapp_business_id" class="form-control"
                                                    placeholder="Enter Business Account ID">
                                                <small>Leave blank if not using Business API</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group-sm">
                                                <label>Webhook Verify Token</label>
                                                <input type="text" name="whatsapp_webhook_token" class="form-control"
                                                    placeholder="Enter Webhook Token">
                                                <small>Token for webhook verification</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Meta Leads Tab -->
                                <div id="facebook-tab" class="tab-pane">
                                    <div class="api-section-header">
                                        <span>
                                            <i class="fa fa-facebook-square"></i> Meta Lead Ads Integration
                                        </span>
                                        <button type="button" class="btn btn-sm btn-white btn-success btn-meta-guide"
                                            style="margin-right:20px;">
                                            <i class="fa fa-book"></i> View Setup Guide
                                        </button>
                                        <label class="enable-toggle">
                                            <input type="checkbox" name="facebook_leads_enabled"
                                                class="ace ace-switch ace-switch-6">
                                            <span class="lbl"
                                                data-lbl="ON&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OFF"></span>
                                        </label>
                                    </div>

                                    <div class="meta-leads-body">
                                        <div class="alert alert-info"
                                            style="margin: 15px 0; padding: 10px; font-size: 12px;">
                                            <i class="fa fa-info-circle"></i>
                                            Configure your Meta app, page and token credentials below. The webhook
                                            endpoint URL is:
                                            <code><?= Yii::$app->request->hostInfo ?>/supersystems/lms/web/index.php?r=crm/meta-webhook</code>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>Verify Token</label>
                                                    <input type="text" name="facebook_verify_token" class="form-control"
                                                        placeholder="Token configured in Meta App" readonly>
                                                    <small>Must match the verify token defined in Meta Developers
                                                        dashboard. Contact administrator to update.</small>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>Page ID</label>
                                                    <input type="text" name="facebook_page_id" class="form-control"
                                                        placeholder="1234567890">
                                                    <small>Facebook Page subscribed to lead notifications</small>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>App ID</label>
                                                    <input type="text" name="facebook_app_id" class="form-control"
                                                        placeholder="Meta App ID">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>App Secret</label>
                                                    <input type="text" name="facebook_app_secret" class="form-control"
                                                        placeholder="Meta App Secret">
                                                    <small>Used for webhook signature validation</small>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>Graph API Version</label>
                                                    <input type="text" name="facebook_api_version" class="form-control"
                                                        placeholder="v19.0">
                                                    <small>Defaults to v19.0 if left blank</small>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>Default Assigned User (ID)</label>
                                                    <input type="number" name="facebook_default_assigned_to"
                                                        class="form-control" placeholder="Optional CRM user ID">
                                                    <small>Leave blank to keep leads unassigned</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>Default Lead Status</label>
                                                    <select name="facebook_default_lead_status" class="form-control">
                                                        <option value="new">New</option>
                                                        <option value="contacted">Contacted</option>
                                                        <option value="qualified">Qualified</option>
                                                        <option value="unqualified">Unqualified</option>
                                                        <option value="converted">Converted</option>
                                                        <option value="lost">Lost</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>Default Lead Source</label>
                                                    <select name="facebook_default_lead_source" class="form-control">
                                                        <option value="social_media">Social Media</option>
                                                        <option value="advertisement">Advertisement</option>
                                                        <option value="website">Website</option>
                                                        <option value="referral">Referral</option>
                                                        <option value="email_campaign">Email Campaign</option>
                                                        <option value="cold_call">Cold Call</option>
                                                        <option value="event">Event</option>
                                                        <option value="other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="form-group-sm">
                                                    <label>Default Lead Score</label>
                                                    <input type="number" name="facebook_default_lead_score"
                                                        class="form-control" min="0" max="100">
                                                    <small>0 - 100 lead score applied to imported leads</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group-sm">
                                                    <label>Long-Lived Page Access Token</label>
                                                    <textarea name="facebook_access_token" class="form-control" rows="3"
                                                        placeholder="EAAG..."></textarea>
                                                    <small>Required to fetch lead details from the Graph API</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group-sm">
                                                    <label>Additional Notes Template</label>
                                                    <textarea name="facebook_notes_template" class="form-control"
                                                        rows="2"
                                                        placeholder="Optional notes to append to each Meta lead"></textarea>
                                                    <small>Static text appended; field data summary is added
                                                        automatically</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Email Tab -->
                                <div id="email-tab" class="tab-pane">
                                    <div class="api-section-header">
                                        <i class="fa fa-envelope"></i> Email (SMTP) Configuration
                                        <label class="enable-toggle">
                                            <input type="checkbox" name="email_enabled"
                                                class="ace ace-switch ace-switch-6">
                                            <span class="lbl"
                                                data-lbl="ON&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OFF"></span>
                                        </label>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Email Provider</label>
                                                <select name="email_provider" class="form-control">
                                                    <option value="smtp">Custom SMTP</option>
                                                    <option value="sendgrid">SendGrid</option>
                                                    <option value="mailgun">Mailgun</option>
                                                    <option value="ses">Amazon SES</option>
                                                    <option value="gmail">Gmail</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>From Email</label>
                                                <input type="email" name="email_from" class="form-control"
                                                    placeholder="noreply@yoursite.com">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>SMTP Host</label>
                                                <input type="text" name="email_smtp_host" class="form-control"
                                                    placeholder="smtp.gmail.com">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>SMTP Port</label>
                                                <select name="email_smtp_port" class="form-control">
                                                    <option value="587">587 (TLS)</option>
                                                    <option value="465">465 (SSL)</option>
                                                    <option value="25">25 (Default)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>SMTP Username</label>
                                                <input type="text" name="email_smtp_username" class="form-control"
                                                    placeholder="your-email@gmail.com">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>SMTP Password</label>
                                                <input type="password" name="email_smtp_password" class="form-control"
                                                    placeholder="••••••••">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Encryption</label>
                                                <select name="email_encryption" class="form-control">
                                                    <option value="tls">TLS</option>
                                                    <option value="ssl">SSL</option>
                                                    <option value="none">None</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>From Name</label>
                                                <input type="text" name="email_from_name" class="form-control"
                                                    placeholder="Your Company Name">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SMS Tab -->
                                <div id="sms-tab" class="tab-pane">
                                    <div class="api-section-header">
                                        <i class="fa fa-commenting"></i> SMS API Configuration
                                        <label class="enable-toggle">
                                            <input type="checkbox" name="sms_enabled"
                                                class="ace ace-switch ace-switch-6">
                                            <span class="lbl"
                                                data-lbl="ON&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;OFF"></span>
                                        </label>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>SMS Provider</label>
                                                <select name="sms_provider" class="form-control">
                                                    <option value="twilio">Twilio</option>
                                                    <option value="nexmo">Nexmo/Vonage</option>
                                                    <option value="plivo">Plivo</option>
                                                    <option value="custom">Custom Provider</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Sender ID / From Number</label>
                                                <input type="text" name="sms_from" class="form-control"
                                                    placeholder="+923001234567">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Account SID / API Key</label>
                                                <input type="text" name="sms_account_sid" class="form-control"
                                                    placeholder="Enter Account SID">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group-sm">
                                                <label>Auth Token / API Secret</label>
                                                <input type="password" name="sms_auth_token" class="form-control"
                                                    placeholder="Enter Auth Token">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group-sm">
                                                <label>API Endpoint (if custom)</label>
                                                <input type="url" name="sms_api_endpoint" class="form-control"
                                                    placeholder="https://api.smsprovider.com/send">
                                                <small>Leave blank if using standard provider</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="clearfix form-actions"
                            style="margin: 0; padding: 15px 20px; background: #f5f5f5; border-top: 1px solid #ddd;">
                            <div class="center">
                                <button type="submit" class="btn btn-save-api">
                                    <i class="ace-icon fa fa-check"></i>
                                    Save Settings
                                </button>
                                <button type="button" class="btn btn-test-api" onclick="testConnection()">
                                    <i class="ace-icon fa fa-flask"></i>
                                    Test Connection
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showMetaLeadSetupGuide() {
        Swal.fire({
            title: '<i class="fa fa-facebook-square"></i> Meta Lead Ads Integration',
            html: `
                <div style="text-align:left;">
                    <p style="margin-bottom:10px;"><strong>Where is the Webhook Endpoint used?</strong><br>
                    Register <code>https://webixpk.com/index.php?r=crm/meta-webhook</code> in the Meta Developers dashboard (under <em>Webhooks</em> for your app) when subscribing your Facebook Page to the <code>leadgen</code> topic. Meta uses it to deliver lead notifications into this system.</p>
                    <hr style="margin:12px 0;">
                    <p style="margin-bottom:8px;"><strong>Step-by-Step Integration (business.facebook.com)</strong></p>
                    <ol style="padding-left:18px; font-size:13px; line-height:1.45;">
                        <li>Create or select a Facebook App with <em>Business</em> type in <a href="https://developers.facebook.com/apps" target="_blank">developers.facebook.com</a>.</li>
                        <li>Under <strong>App Review → Permissions</strong>, request <code>leads_retrieval</code> (and any other required permissions).</li>
                        <li>In <strong>Webhooks</strong>, choose <em>Page</em> as the object, click <em>Subscribe to this object</em>, and supply:
                            <ul style="margin:6px 0 8px 18px; list-style:disc;">
                                <li>Callback URL: <code>https://webixpk.com/index.php?r=crm/meta-webhook</code></li>
                                <li>Verify Token: use the value stored in this panel (read-only).</li>
                            </ul>
                        </li>
                        <li>Generate a long-lived Page Access Token:
                            <ul style="margin:6px 0 8px 18px; list-style:disc;">
                                <li>Use Graph API Explorer or Meta Business Suite to create a Page token with <code>leads_retrieval</code>.</li>
                                <li>Exchange the short-lived token for a long-lived token and paste it into this panel.</li>
                            </ul>
                        </li>
                        <li>Subscribe your Facebook Page to the webhook under <strong>Webhooks → Page</strong> by selecting the page and clicking <em>Subscribe</em>.</li>
                        <li>In this system’s Meta Lead Ads tab, fill in:
                            <ul style="margin:6px 0 8px 18px; list-style:disc;">
                                <li>Verify Token, Page ID, App ID, App Secret, Long-Lived Page Access Token.</li>
                                <li>Optional defaults (status, source, score, assigned user, notes template).</li>
                            </ul>
                            Then click <strong>Save Settings</strong>.
                        </li>
                        <li>Back in Meta, use the <strong>Test Webhook</strong> or <strong>Test Lead</strong> button to send a sample lead and confirm it appears in CRM leads.</li>
                    </ol>
                    <p style="margin-top:12px;">Tip: monitor <code>runtime/logs/app.log</code> for webhook activity and errors during testing.</p>
                </div>
            `,
            width: 720,
            confirmButtonText: '<i class="fa fa-thumbs-up"></i> Got it',
            confirmButtonColor: '#3b5998'
        });
    }

    function loadApiSettings() {
        $.ajax({
            url: 'index.php?r=onlinepayments/getgatewaysettings',
            type: 'GET',
            dataType: 'json',
            success: function(result) {
                if (result.success && result.data) {
                    var data = result.data;
                    var form = $('#apiSettingsForm');

                    // Populate form fields
                    $.each(data, function(key, value) {
                        var input = form.find('[name="' + key + '"]');
                        if (input.length) {
                            if (input.attr('type') === 'checkbox') {
                                input.prop('checked', value == 1);
                            } else {
                                input.val(value);
                            }
                        }
                    });
                }
            },
            error: function() {
                console.error('Error loading API settings');
            }
        });
    }

    function testConnection() {
        var activeTab = $('#apiTabs li.active a').attr('href');
        var apiType = '';

        // Determine API type from active tab
        if (activeTab.indexOf('stripe') !== -1) apiType = 'stripe';
        else if (activeTab.indexOf('whatsapp') !== -1) apiType = 'whatsapp';
        else if (activeTab.indexOf('facebook') !== -1) {
            Swal.fire({
                icon: 'info',
                title: '<i class="fa fa-facebook-square"></i> Manual Verification Required',
                html: '<p style="font-size: 15px;">Meta Lead Ads integration does not support automated testing. </p><p style="font-size: 13px; color: #666;">Please use the Meta Developers dashboard to send a test lead and review the webhook logs.</p>',
                confirmButtonText: 'Got it',
                confirmButtonColor: '#3b5998'
            });
            return;
        } else if (activeTab.indexOf('email') !== -1) apiType = 'email';
        else if (activeTab.indexOf('sms') !== -1) apiType = 'sms';
        else apiType = 'stripe'; // default

        $.ajax({
            url: '<?= \yii\helpers\Url::to(['config/testapiconnection']) ?>',
            type: 'POST',
            data: {
                api_type: apiType
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    bootbox.alert({
                        message: '<div class="alert alert-success"><i class="fa fa-check"></i> ' +
                            response.message + '</div>',
                        className: 'bootbox-sm'
                    });
                } else {
                    bootbox.alert({
                        message: '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' +
                            response.message + '</div>',
                        className: 'bootbox-sm'
                    });
                }
            },
            error: function() {
                bootbox.alert({
                    message: '<div class="alert alert-danger"><i class="fa fa-times"></i> An error occurred while testing connection.</div>',
                    className: 'bootbox-sm'
                });
            }
        });
    }

    jQuery(function($) {
        $(document).on('click', '.btn-meta-guide', showMetaLeadSetupGuide);
        // Load saved settings on page load
        loadApiSettings();

        // Form submission
        $('#apiSettingsForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            var $btn = $(this).find('.btn-save-api');
            var originalText = $btn.html();

            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

            $.ajax({
                url: 'index.php?r=onlinepayments/savegatewaysettings',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $btn.prop('disabled', false).html(originalText);

                    if (response.success) {
                        // Build detailed HTML message
                        let detailsHtml = '';
                        if (response.details) {
                            detailsHtml =
                                '<div style="margin-top: 15px; padding: 15px; background: #f8f9fa; border-radius: 6px; text-align: left;">';
                            detailsHtml +=
                                '<div style="margin-bottom: 10px;"><i class="fa fa-info-circle" style="color: #667eea;"></i> <strong>Summary:</strong></div>';

                            if (response.details.updated > 0) {
                                detailsHtml +=
                                    '<div style="margin-left: 20px; margin-bottom: 5px;"><i class="fa fa-edit" style="color: #ffc107;"></i> Updated: <strong>' +
                                    response.details.updated + '</strong> fields</div>';
                            }
                            if (response.details.created > 0) {
                                detailsHtml +=
                                    '<div style="margin-left: 20px; margin-bottom: 5px;"><i class="fa fa-plus-circle" style="color: #28a745;"></i> Created: <strong>' +
                                    response.details.created + '</strong> fields</div>';
                            }

                            if (response.details.gateways) {
                                detailsHtml +=
                                    '<div style="margin-left: 20px; margin-top: 10px;"><i class="fa fa-credit-card" style="color: #667eea;"></i> Affected Gateways: <strong>' +
                                    response.details.gateways + '</strong></div>';
                            }

                            if (response.details.gateway_summary && response.details
                                .gateway_summary.length > 0) {
                                detailsHtml +=
                                    '<div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #dee2e6;">';
                                response.details.gateway_summary.forEach(function(summary) {
                                    detailsHtml +=
                                        '<div style="margin-left: 20px; margin-bottom: 3px;"><i class="fa fa-check-circle" style="color: #28a745;"></i> ' +
                                        summary + '</div>';
                                });
                                detailsHtml += '</div>';
                            }

                            detailsHtml += '</div>';
                        }

                        Swal.fire({
                            icon: 'success',
                            title: '<i class="fa fa-check-circle"></i> Settings Saved!',
                            html: '<div style="text-align: center;"><p style="font-size: 16px; margin-bottom: 10px;">' +
                                response.message + '</p>' + detailsHtml + '</div>',
                            width: '600px',
                            confirmButtonText: '<i class="fa fa-thumbs-up"></i> Great!',
                            confirmButtonColor: '#667eea',
                            showClass: {
                                popup: 'animate__animated animate__bounceIn'
                            },
                            hideClass: {
                                popup: 'animate__animated animate__fadeOut'
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: '<i class="fa fa-exclamation-circle"></i> Save Failed',
                            html: '<p style="font-size: 15px;">' + response.message +
                                '</p>',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#d9534f'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $btn.prop('disabled', false).html(originalText);

                    Swal.fire({
                        icon: 'error',
                        title: '<i class="fa fa-times-circle"></i> Connection Error',
                        html: '<p style="font-size: 15px;">An error occurred while saving settings.</p><p style="font-size: 13px; color: #666;">Please check your connection and try again.</p>',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#d9534f'
                    });
                }
            });
        });
    });
</script>