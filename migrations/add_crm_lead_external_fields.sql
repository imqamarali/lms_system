-- =====================================================
-- CRM Leads External Integration Fields Migration
-- =====================================================
-- Adds columns required to store external webhook payloads
-- and prevent duplicate lead imports from Meta Lead Ads.
-- Run this script against your database after deploying
-- the webhook implementation.
-- =====================================================

ALTER TABLE `crm_leads`
    ADD COLUMN `external_source` VARCHAR(100) NULL DEFAULT NULL AFTER `notes`,
    ADD COLUMN `external_id` VARCHAR(100) NULL DEFAULT NULL AFTER `external_source`,
    ADD COLUMN `external_payload` LONGTEXT NULL AFTER `external_id`,
    ADD UNIQUE KEY `idx_crm_leads_external_source_id` (`external_source`, `external_id`);


