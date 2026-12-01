#!/usr/bin/php
<?php
/**
 * Monthly Fee Generation Cron Job
 * 
 * Run this script at the start of each month to auto-generate monthly fees
 * 
 * Cron Schedule (1st of every month at 00:01):
 * 1 0 1 * * /usr/bin/php /path/to/admin/cron/monthly_fee_generation.php
 * 
 * Or run manually:
 * php /path/to/admin/cron/monthly_fee_generation.php
 */

// Bootstrap Yii application
require(__DIR__ . '/../vendor/autoload.php');
require(__DIR__ . '/../vendor/yiisoft/yii2/Yii.php');

$config = require(__DIR__ . '/../config/web.php');

(new yii\web\Application($config))->runAction('fee/generate-monthly-fees');

echo "Monthly fee generation completed at " . date('Y-m-d H:i:s') . "\n";
?>