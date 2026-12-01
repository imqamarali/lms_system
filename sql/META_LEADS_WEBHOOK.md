# Meta Lead Ads Webhook Integration

This document describes how to configure the Meta (Facebook) Lead Ads webhook that now feeds directly into the CRM leads module.

## Webhook Endpoint

- **URL:** `https://<your-domain>/index.php?r=crm/meta-webhook`
- **Methods:** `GET` for verification, `POST` for lead notifications
- **Security:** Optional signature validation using your Meta App Secret

## Required Settings

Navigate to **Configuration → API Integrations → Meta Leads** and complete:

| Field                                     | Description                                                      |
| ----------------------------------------- | ---------------------------------------------------------------- |
| `facebook_leads_enabled`                  | Enable/disable the integration per school                        |
| `facebook_verify_token`                   | Token saved in CRM (read-only) used when subscribing the webhook |
| `facebook_page_id`                        | Page ID that owns the lead form                                  |
| `facebook_app_id` / `facebook_app_secret` | Credentials of the Meta App connected to the page                |
| `facebook_access_token`                   | Long-lived Page Access Token with `leads_retrieval` permission   |
| `facebook_api_version`                    | Graph API version (defaults to `v19.0`)                          |
| `facebook_default_lead_status`            | CRM status applied to imported leads                             |
| `facebook_default_lead_source`            | CRM lead source applied during import                            |
| `facebook_default_lead_score`             | Numeric score (0-100) applied to each lead                       |
| `facebook_default_assigned_to`            | Optional CRM user ID for auto-assignment                         |
| `facebook_notes_template`                 | Optional static notes prepended to the captured field summary    |

All settings are stored in the `api_settings` table per school. Multiple schools can subscribe to different pages by using unique `facebook_page_id` values.

## Verification Flow

1. Subscribe the `webhook/meta-leads` endpoint to the **Page Lead Generation** webhook via the Meta Developer dashboard.
2. Meta will issue a GET request with `hub.mode`, `hub.verify_token`, and `hub.challenge`.
3. The webhook validates the verify token against the configured school and echoes back the challenge string.

## Lead Delivery Flow

1. Meta sends a `leadgen` change notification via POST.
2. The webhook validates the optional `X-Hub-Signature-256` header if an App Secret is provided.
3. The Graph API is called using the configured Page Access Token (and App Secret proof) to fetch the lead field data.
4. A CRM lead is created (or deduplicated) with:
   - `external_source = facebook_lead_ads`
   - `external_id = leadgen_id`
   - Original payload persisted to `external_payload`
5. Lead status, source, score, and assignment honour the defaults saved in settings.

Duplicate events are ignored using a unique index on `(external_source, external_id)`.

## Sample Payload

```json
{
  "object": "page",
  "entry": [
    {
      "id": "1234567890",
      "time": 1698675300,
      "changes": [
        {
          "field": "leadgen",
          "value": {
            "leadgen_id": "9876543210",
            "form_id": "135791113",
            "page_id": "1234567890",
            "created_time": 1698675280
          }
        }
      ]
    }
  ]
}
```

## Database Changes

Run `migrations/add_crm_lead_external_fields.sql` to add:

- `external_source`, `external_id`, `external_payload` columns to `crm_leads`
- Unique index `idx_crm_leads_external_source_id` for deduplication

## Testing Tips

- Use the Meta Developers **Test Leads** feature to send sample submissions.
- Monitor `runtime/logs/app.log` for webhook processing details.
- Configure different pages with distinct verify tokens if multiple schools are present.
