<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Fees';

?>

<style>
    .red {
        color: #d15b47;
        font-weight: bold;
    }

    .green {
        color: #82af6f;
        font-weight: bold;
    }

    /* Stats Chips Styling */
    .stats-chips-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: nowrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .stat-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        background: white;
        border-radius: 20px;
        transition: all 0.3s ease;
        flex: 1;
        min-width: 0;
        max-width: 100%;
    }

    .stat-chip:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .stat-chip-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: white;
        flex-shrink: 0;
    }

    .stat-chip-content {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-width: 0;
    }

    .stat-chip-label {
        font-size: 9px;
        text-transform: uppercase;
        color: #666;
        font-weight: 600;
        letter-spacing: 0.3px;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .stat-chip-value {
        font-size: 13px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .stat-chip-blue .stat-chip-icon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .stat-chip-blue .stat-chip-value {
        color: #667eea;
    }

    .stat-chip-green .stat-chip-icon {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }

    .stat-chip-green .stat-chip-value {
        color: #11998e;
    }

    .stat-chip-orange .stat-chip-icon {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .stat-chip-orange .stat-chip-value {
        color: #f5576c;
    }

    .stat-chip-purple .stat-chip-icon {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .stat-chip-purple .stat-chip-value {
        color: #4facfe;
    }

    @media (max-width: 768px) {
        .stats-chips-container {
            padding: 5px;
            gap: 8px;
            flex-wrap: wrap;
        }

        .stat-chip {
            min-width: calc(50% - 4px);
            max-width: calc(50% - 4px);
            padding: 6px 10px;
            flex: 0 0 calc(50% - 4px);
        }

        .stat-chip-icon {
            width: 28px;
            height: 28px;
            font-size: 12px;
        }

        .stat-chip-label {
            font-size: 8px;
        }

        .stat-chip-value {
            font-size: 11px;
        }
    }

    @media (max-width: 480px) {
        .stats-chips-container {
            flex-wrap: wrap;
            gap: 6px;
        }

        .stat-chip {
            min-width: calc(50% - 3px);
            max-width: calc(50% - 3px);
            flex: 0 0 calc(50% - 3px);
            padding: 6px 8px;
        }

        .stat-chip-icon {
            width: 24px;
            height: 24px;
            font-size: 11px;
        }

        .stat-chip-label {
            font-size: 7px;
        }

        .stat-chip-value {
            font-size: 10px;
        }
    }

    /* Mobile responsive tables */
    @media (max-width: 768px) {
        .table-responsive-mobile {
            /* overflow-x: auto; */
            /* -webkit-overflow-scrolling: touch; */
        }

        .table-responsive-mobile table {
            min-width: 300px;
        }

        /* Stack columns on mobile */
        .col-sm-8,
        .col-sm-4 {
            width: 100%;
            margin-bottom: 15px;
        }

        /* Make fee summary table responsive */
        .col-sm-4.col-xs-12 {
            width: 100%;
            max-width: 100%;
            padding: 0 10px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .col-sm-4 .alert {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .col-sm-4 .alert h5 {
            margin: 0 0 10px 0;
            font-size: 14px;
            word-wrap: break-word;
        }

        .table-responsive-mobile {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .fee-summary-table {
            font-size: 11px;
            table-layout: fixed;
            width: 100%;
            max-width: 100%;
            margin: 0;
            border-collapse: collapse;
        }

        .fee-summary-table tbody,
        .fee-summary-table tr {
            width: 100%;
            max-width: 100%;
        }

        .fee-summary-table td {
            padding: 6px 8px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            vertical-align: middle;
            box-sizing: border-box;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fee-summary-table td:first-child {
            width: 58%;
            font-weight: 500;
            padding-right: 6px;
        }

        .fee-summary-table td:last-child {
            width: 42%;
            text-align: right !important;
            font-weight: 600;
            padding-left: 6px;
        }

        .fee-summary-table td:last-child strong {
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fee-summary-table tr.info td,
        .fee-summary-table tr.success td,
        .fee-summary-table tr.danger td,
        .fee-summary-table tr.warning td,
        .fee-summary-table tr.active td {
            font-weight: 700;
        }

        /* Latest Payment Details Table */
        .col-sm-4 .alert-success {
            overflow: hidden;
        }

        .col-sm-4 .alert-success table {
            width: 100%;
            max-width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        .col-sm-4 .alert-success table td {
            box-sizing: border-box;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .col-sm-4 .alert-success table td:first-child {
            width: 48%;
            padding-right: 6px;
        }

        .col-sm-4 .alert-success table td:last-child {
            width: 52%;
            padding-left: 6px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* Adjust widget headers on mobile */
        .widget-header h4 {
            font-size: 14px;
        }

        .widget-header .widget-toolbar {
            margin-top: 5px;
            float: none;
            width: 100%;
            text-align: center;
        }

        .widget-header .widget-toolbar .btn {
            padding: 6px 12px;
            font-size: 12px;
            width: 100%;
            margin-top: 5px;
        }

        /* Make widget headers stack on mobile */
        .widget-header {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .widget-header .widget-title {
            width: 100%;
        }

        /* Payment history table on mobile */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-responsive table {
            font-size: 12px;
        }

        .table-responsive th,
        .table-responsive td {
            padding: 8px 6px;
            white-space: nowrap;
        }

        /* Payment details cards on mobile */
        .payment-details-mobile {
            display: block;
        }

        .payment-details-mobile .col-sm-3,
        .payment-details-mobile .col-sm-2 {
            width: 100%;
            margin-bottom: 10px;
        }

        /* Alert boxes on mobile */
        .alert {
            padding: 12px;
            font-size: 13px;
        }

        .alert h5 {
            font-size: 14px;
            margin-bottom: 10px;
        }

        /* Widget main padding on mobile */
        .widget-main {
            padding: 10px !important;
        }

        /* Better spacing for fee structure items */
        .fee-structure-item {
            margin-bottom: 15px !important;
        }

        /* Payment details better spacing */
        .payment-details-mobile .col-xs-6,
        .payment-details-mobile .col-xs-12 {
            margin-bottom: 10px;
        }
    }

    @media (max-width: 480px) {
        .col-sm-4.col-xs-12 {
            width: 100%;
            max-width: 100%;
            padding: 0 5px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .col-sm-4 .alert {
            width: 100%;
            max-width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .table-responsive-mobile {
            width: 100%;
            max-width: 100%;
            overflow: hidden;
            overflow-x: auto;
        }

        .fee-summary-table {
            font-size: 10px;
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
        }

        .fee-summary-table tbody,
        .fee-summary-table tr {
            width: 100%;
            max-width: 100%;
        }

        .fee-summary-table td {
            padding: 5px 4px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            box-sizing: border-box;
            overflow: hidden;
        }

        .fee-summary-table td:first-child {
            width: 56%;
            font-size: 10px;
            padding-right: 4px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .fee-summary-table td:last-child {
            width: 44%;
            font-size: 10px;
            padding-left: 4px;
            box-sizing: border-box;
            overflow: hidden;
            text-align: right !important;
        }

        .fee-summary-table td:last-child strong {
            font-size: 11px;
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .alert.alert-info h5,
        .alert.alert-success h5 {
            font-size: 12px;
            margin-bottom: 8px;
        }

        /* Latest Payment Details Table on Mobile */
        .col-sm-4 .alert-success {
            padding: 10px;
            overflow: hidden;
        }

        .col-sm-4 .alert-success h5 {
            font-size: 12px;
            margin-bottom: 8px;
            word-wrap: break-word;
        }

        .col-sm-4 .alert-success table {
            font-size: 10px;
            width: 100%;
            max-width: 100%;
            border-collapse: collapse;
        }

        .col-sm-4 .alert-success table td {
            padding: 4px 2px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            box-sizing: border-box;
            overflow: hidden;
        }

        .col-sm-4 .alert-success table td:first-child {
            width: 46%;
            font-size: 10px;
            padding-right: 4px;
        }

        .col-sm-4 .alert-success table td:last-child {
            width: 54%;
            font-size: 11px;
            padding-left: 4px;
        }

        .col-sm-4 .alert-success table .label {
            font-size: 9px;
            padding: 2px 6px;
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }

    /* Fee Code Chips for Mobile */
    .fee-codes-chips-container {
        display: none;
    }

    @media (max-width: 768px) {
        .fee-table-desktop {
            display: none;
        }

        .fee-codes-chips-container {
            display: flex;
            overflow-x: auto;
            overflow-y: hidden;
            gap: 12px;
            padding: 10px 0;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            /* Hide scrollbar for cleaner look */
            scrollbar-width: thin;
            scrollbar-color: #667eea #f1f1f1;
        }

        .fee-codes-chips-container::-webkit-scrollbar {
            height: 6px;
        }

        .fee-codes-chips-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .fee-codes-chips-container::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .fee-codes-chips-container::-webkit-scrollbar-thumb:hover {
            background: #5568d3;
        }

        .fee-code-chip {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            flex: 0 0 260px;
            min-width: 250px;
            max-width: 250px;
            height: 135px;
            display: flex;
            flex-direction: column;
        }

        .fee-code-chip:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .fee-code-chip-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e9ecef;
            flex-shrink: 0;
        }

        .fee-code-chip-title {
            font-size: 13px;
            font-weight: 700;
            color: #2c3e50;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 150px;
        }

        .fee-code-chip-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .fee-code-chip-body {
            display: grid;
            grid-template-columns: 0.5fr 0.5fr;
            gap: 2px;
            flex: 1;
            overflow-y: auto;
        }

        .fee-code-chip-item {
            display: flex;
            flex-direction: column;
        }

        .fee-code-chip-item.full-width {
            grid-column: 1 / -1;
        }

        .fee-code-chip-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: 600;
            letter-spacing: 0.3px;
            margin-bottom: 0px;
        }

        .fee-code-chip-value {
            font-size: 12px;
            font-weight: 700;
            color: #2c3e50;
            line-height: 1.2;
        }

        .fee-code-chip-value.amount {
            color: #667eea;
            font-size: 14px;
        }

        .fee-code-chip-value.overdue {
            color: #dc3545;
        }

        .fee-code-chip-value.success {
            color: #28a745;
        }

        .fee-code-chip-overdue-label {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 9px;
            font-weight: 600;
            margin-left: 4px;
        }

        .fee-code-chip-fine-detail {
            font-size: 10px;
            color: #6c757d;
            margin-top: 2px;
            line-height: 1.3;
        }
    }

    /* Mobile Filters */
    .mobile-filters-container {
        display: none;
        margin-bottom: 20px;
        padding: 15px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
    }

    @media (max-width: 768px) {
        .mobile-filters-container {
            display: block;
        }
    }

    .filters-row {
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }

    .filter-item {
        flex: 1;
        min-width: 0;
    }

    .filter-item label {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        color: #6c757d;
        font-weight: 600;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
    }

    .filter-item select,
    .filter-item input {
        width: 100%;
        padding: 8px 10px;
        font-size: 13px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: white;
        color: #2c3e50;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .filter-item select:focus,
    .filter-item input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .filter-btn {
        padding: 8px 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
    }

    .filter-btn:active {
        transform: translateY(0);
    }

    .filter-btn i {
        margin-right: 5px;
    }

    @media (max-width: 480px) {
        .filters-row {
            gap: 8px;
        }

        .filter-item label {
            font-size: 10px;
        }

        .filter-item select,
        .filter-item input {
            padding: 6px 8px;
            font-size: 12px;
        }

        .filter-btn {
            padding: 6px 12px;
            font-size: 11px;
        }

        .filter-btn i {
            margin-right: 3px;
        }
    }

    .fee-structure-container {
        position: relative;
    }

    .loading-overlay {
        display: none;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        z-index: 1000;
        justify-content: center;
        align-items: center;
        min-height: 200px;
    }

    .loading-overlay.active {
        display: flex;
    }

    .loading-spinner {
        text-align: center;
    }

    .loading-spinner i {
        font-size: 48px;
        color: #667eea;
        animation: spin 1s linear infinite;
    }

    .loading-spinner p {
        margin-top: 10px;
        color: #6c757d;
        font-weight: 600;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .fee-structure-item {
        transition: all 0.3s ease;
    }

    .fee-structure-item.hidden-by-filter {
        display: none !important;
    }

    /* Responsive Payment Details Visibility */
    .payment-details-desktop {
        display: block;
    }

    .payment-details-mobile-only {
        display: none;
    }

    @media (max-width: 768px) {
        .payment-details-desktop {
            display: none !important;
        }

        .payment-details-mobile-only {
            display: block !important;
        }
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div>
            <div class="row">
                <div class="col-xs-12">
                    <!-- Fee Summary Chips -->
                    <div class="stats-chips-container">
                        <?php
                        $total_fee = $fee_summary['total_fee'] ?? 0;
                        $total_paid = $fee_summary['total_paid'] ?? 0;
                        $total_balance = $fee_summary['total_balance'] ?? 0;
                        $percentage = $total_fee > 0 ? round(($total_paid / $total_fee) * 100, 1) : 0;
                        ?>
                        <div class="stat-chip stat-chip-blue">
                            <div class="stat-chip-icon">
                                <i class="fa fa-money"></i>
                            </div>
                            <div class="stat-chip-content">
                                <div class="stat-chip-label">Total Fee</div>
                                <div class="stat-chip-value">Rs <?= number_format($total_fee, 2) ?></div>
                            </div>
                        </div>

                        <div class="stat-chip stat-chip-green">
                            <div class="stat-chip-icon">
                                <i class="fa fa-check-circle"></i>
                            </div>
                            <div class="stat-chip-content">
                                <div class="stat-chip-label">Paid Amount</div>
                                <div class="stat-chip-value">Rs <?= number_format($total_paid, 2) ?></div>
                            </div>
                        </div>

                        <div class="stat-chip stat-chip-orange">
                            <div class="stat-chip-icon">
                                <i class="fa fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-chip-content">
                                <div class="stat-chip-label">Balance Due</div>
                                <div class="stat-chip-value">Rs <?= number_format($total_balance, 2) ?></div>
                            </div>
                        </div>

                        <div class="stat-chip stat-chip-purple">
                            <div class="stat-chip-icon">
                                <i class="fa fa-percent"></i>
                            </div>
                            <div class="stat-chip-content">
                                <div class="stat-chip-label">Payment Status</div>
                                <div class="stat-chip-value"><?= $percentage ?>%</div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Filters -->
                    <div class="mobile-filters-container">
                        <div class="filters-row">
                            <div class="filter-item">
                                <label for="filter-month">
                                    <i class="fa fa-calendar"></i> Fee Month
                                </label>
                                <input type="month" id="filter-month" class="form-control" placeholder="All Months">
                            </div>
                            <div class="filter-item">
                                <label for="filter-status">
                                    <i class="fa fa-filter"></i> Status
                                </label>
                                <select id="filter-status" class="form-control">
                                    <option value="">All Status</option>
                                    <option value="paid">Paid</option>
                                    <option value="unpaid">Unpaid</option>
                                    <option value="overdue">Having Overdue</option>
                                </select>
                            </div>
                            <div class="filter-item" style="flex: 0.5;">
                                <button type="button" class="filter-btn" onclick="applyFeeFilters()">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Fee Structure Details -->
                    <div class="fee-structure-container">
                        <div class="loading-overlay" id="feeLoadingOverlay">
                            <div class="loading-spinner">
                                <i class="fa fa-spinner fa-spin"></i>
                                <p>Loading fee records...</p>
                            </div>
                        </div>
                        <div id="feeStructureContent">
                            <?php if (!empty($fee_structure)): ?>
                                <?php foreach ($fee_structure as $structure): ?>
                                    <?php
                                    $feeMonthValue = $structure['fee_month'] ?? $structure['created_at'] ?? '';
                                    $dataMonth = '';
                                    if (!empty($feeMonthValue)) {
                                        $dataMonth = date('Y-m', strtotime($feeMonthValue));
                                    }
                                    $feeMonth = $structure['fee_month'] ?? $structure['created_at'] ?? null;
                                    $gross_amount = floatval($structure['gross_amount'] ?? 0);
                                    $discount_amount = floatval($structure['discount_amount'] ?? 0);
                                    $waiver_amount = floatval($structure['waiver_amount'] ?? 0);
                                    $paid_amount = floatval($structure['paid_amount'] ?? 0);
                                    $balance_amount = floatval($structure['balance_amount'] ?? 0);
                                    $fine_amount = floatval($structure['fine_amount'] ?? 0);
                                    $net_amount = floatval($structure['net_amount'] ?? $gross_amount);
                                    $due_date = $structure['due_date'] ?? null;
                                    $payment_status = $structure['payment_status'] ?? 'pending';

                                    $status_class = 'label-warning';
                                    if ($payment_status === 'paid') $status_class = 'label-success';
                                    elseif ($payment_status === 'overdue') $status_class = 'label-danger';
                                    elseif ($payment_status === 'partial') $status_class = 'label-info';

                                    $totalOverdueForStructure = $structure['totalOverdueForStructure'] ?? 0;
                                    ?>
                                    <div class="widget-box fee-structure-item" style="margin-bottom: 20px;"
                                        data-fee-month="<?= $dataMonth ?>" data-payment-status="<?= $payment_status ?>"
                                        data-has-overdue="<?= $totalOverdueForStructure > 0 ? 'yes' : 'no' ?>">
                                        <div class="widget-header widget-header-flat"
                                            style="<?= ($payment_status === 'paid' && $balance_amount == 0) ? 'background: linear-gradient(135deg, #28a745 0%, #20c997 100%);' : '' ?>">
                                            <h4 class="widget-title lighter"
                                                style="<?= ($payment_status === 'paid' && $balance_amount == 0) ? 'color: white;' : '' ?>">
                                                <i class="ace-icon fa fa-list"></i>
                                                <?= htmlspecialchars($structure['fee_group_name'] ?? 'N/A') ?>
                                                <span class="label <?= $status_class ?>"><?= ucfirst($payment_status) ?></span>
                                                <?php if (!empty($feeMonth)): ?>
                                                    <span class="label label-primary" style="margin-left: 5px;">
                                                        <i class="fa fa-calendar"></i>
                                                        <?= date('M Y', strtotime($feeMonth)) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </h4>
                                            <?php if ($balance_amount > 0 && isset($permissions['can_edit']) && $permissions['can_edit'] == 1): ?>
                                                <div class="widget-toolbar">
                                                    <button type="button" class="btn btn-sm btn-success pay-online-btn"
                                                        data-fee-structure-id="<?= $structure['fee_structure_id'] ?>"
                                                        data-balance-amount="<?= $balance_amount ?>"
                                                        data-overdue-fine="<?= $totalOverdueForStructure ?>"
                                                        data-total-payable="<?= $balance_amount + $totalOverdueForStructure ?>">
                                                        <i class="ace-icon fa fa-credit-card"></i>
                                                        Pay Online
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="widget-body">
                                            <div class="widget-main padding-8">
                                                <div class="row">
                                                    <div class="col-sm-8 col-xs-12">
                                                        <div class="table-responsive-mobile">
                                                            <table
                                                                class="table table-striped table-bordered table-hover no_search fee-table-desktop">
                                                                <thead>
                                                                    <tr
                                                                        style="background: repeat-x #F2F2F2;background-image: -webkit-linear-gradient(top, #F8F8F8 0, #ECECEC 100%);background-image: -o-linear-gradient(top,#F8F8F8 0,#ECECEC 100%)">
                                                                        <th>Fee Type</th>
                                                                        <th>Code</th>
                                                                        <th class="text-right">Amount</th>
                                                                        <th>Due Date</th>
                                                                        <th>Fine</th>
                                                                        <th class="text-right">Overdue</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    // Use controller-calculated totalOverdueForStructure
                                                                    $totalOverdueForStructure = $structure['totalOverdueForStructure'] ?? 0;

                                                                    if (!empty($structure['fee_codes'])):
                                                                        foreach ($structure['fee_codes'] as $code):
                                                                            // Calculate overdue amount for display in table (per fee code)
                                                                            $overdueAmount = 0;
                                                                            $daysOverdue = 0;
                                                                            $perDayCharge = 0;

                                                                            if (!empty($structure['due_date']) && $code['fine_type'] !== 'none') {
                                                                                $dueDate = new DateTime($structure['due_date']);
                                                                                $today = new DateTime();
                                                                                $gracePeriod = (int)($code['grace_period_days'] ?? 0);

                                                                                // Add grace period to due date
                                                                                $dueDate->modify("+{$gracePeriod} days");

                                                                                if ($today > $dueDate && $structure['balance_amount'] > 0) {
                                                                                    $daysOverdue = $today->diff($dueDate)->days;

                                                                                    // Calculate per-day charge based on fine type
                                                                                    if ($code['fine_type'] === 'percentage') {
                                                                                        // Percentage: (amount × percentage / 100) per day
                                                                                        $perDayCharge = ($code['amount'] * $code['fine_value'] / 100);
                                                                                        $overdueAmount = $perDayCharge * $daysOverdue;
                                                                                    } else {
                                                                                        // Fixed/Amount: fixed value per day
                                                                                        $perDayCharge = $code['fine_value'];
                                                                                        $overdueAmount = $perDayCharge * $daysOverdue;
                                                                                    }
                                                                                }
                                                                            }
                                                                    ?>
                                                                            <tr>
                                                                                <td><?= htmlspecialchars($code['fee_type_name'] ?? 'N/A') ?>
                                                                                </td>
                                                                                <td><span
                                                                                        class="badge"><?= $code['fee_code'] ?? 'N/A' ?></span>
                                                                                </td>
                                                                                <td class="text-right">Rs.
                                                                                    <?= number_format($code['amount'] ?? 0, 2) ?></td>
                                                                                <td>
                                                                                    <?php if (!empty($code['due_day'])): ?>
                                                                                        <?php
                                                                                        $dueDay = (int)$code['due_day'];
                                                                                        $currentDay = (int)date('j'); // Day of month without leading zeros
                                                                                        $currentMonth = date('Y-m');
                                                                                        $lastDayOfMonth = (int)date('t');

                                                                                        // Adjust if due_day exceeds last day of current month
                                                                                        $actualDueDay = min($dueDay, $lastDayOfMonth);

                                                                                        // Check if overdue (current day passed the due day this month)
                                                                                        $isOverdue = ($currentDay > $actualDueDay);

                                                                                        // Get suffix
                                                                                        $suffix = 'th';
                                                                                        if ($dueDay % 10 == 1 && $dueDay != 11) $suffix = 'st';
                                                                                        elseif ($dueDay % 10 == 2 && $dueDay != 12) $suffix = 'nd';
                                                                                        elseif ($dueDay % 10 == 3 && $dueDay != 13) $suffix = 'rd';
                                                                                        ?>
                                                                                        <?= $dueDay ?><?= $suffix ?> of Month
                                                                                        <?php if ($isOverdue): ?>
                                                                                            <span class="label label-danger">Overdue</span>
                                                                                        <?php endif; ?>
                                                                                    <?php else: ?>
                                                                                        -
                                                                                    <?php endif; ?>
                                                                                </td>
                                                                                <td>
                                                                                    <?php if ($code['fine_type'] !== 'none'): ?>
                                                                                        <?= $code['fine_value'] ?>
                                                                                        <?= $code['fine_type'] === 'percentage' ? '%' : 'Rs.' ?>/day
                                                                                    <?php else: ?>
                                                                                        -
                                                                                    <?php endif; ?>
                                                                                </td>
                                                                                <td class="text-right">
                                                                                    <?php if ($overdueAmount > 0): ?>
                                                                                        <span class="text-danger"
                                                                                            style="font-weight: bold;">
                                                                                            Rs. <?= number_format($overdueAmount, 2) ?>
                                                                                        </span>
                                                                                        <br>
                                                                                        <small class="text-muted">
                                                                                            (Rs. <?= number_format($perDayCharge, 2) ?>/day
                                                                                            ×
                                                                                            <?= $daysOverdue ?> days)
                                                                                        </small>
                                                                                    <?php else: ?>
                                                                                        <span class="text-success">-</span>
                                                                                    <?php endif; ?>
                                                                                </td>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    <?php else: ?>
                                                                        <tr>
                                                                            <td colspan="6" class="text-center">No fee codes found
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                </tbody>
                                                            </table>

                                                            <!-- Mobile Chips View -->
                                                            <div class="fee-codes-chips-container">
                                                                <?php
                                                                // Use controller-calculated totalOverdueForStructure
                                                                $totalOverdueForStructure = $structure['totalOverdueForStructure'] ?? 0;

                                                                if (!empty($structure['fee_codes'])):
                                                                    foreach ($structure['fee_codes'] as $code):
                                                                        // Calculate overdue amount for display in chips (per fee code)
                                                                        $overdueAmount = 0;
                                                                        $daysOverdue = 0;
                                                                        $perDayCharge = 0;

                                                                        if (!empty($structure['due_date']) && $code['fine_type'] !== 'none') {
                                                                            $dueDate = new DateTime($structure['due_date']);
                                                                            $today = new DateTime();
                                                                            $gracePeriod = (int)($code['grace_period_days'] ?? 0);

                                                                            // Add grace period to due date
                                                                            $dueDate->modify("+{$gracePeriod} days");

                                                                            if ($today > $dueDate && $structure['balance_amount'] > 0) {
                                                                                $daysOverdue = $today->diff($dueDate)->days;

                                                                                // Calculate per-day charge based on fine type
                                                                                if ($code['fine_type'] === 'percentage') {
                                                                                    // Percentage: (amount × percentage / 100) per day
                                                                                    $perDayCharge = ($code['amount'] * $code['fine_value'] / 100);
                                                                                    $overdueAmount = $perDayCharge * $daysOverdue;
                                                                                } else {
                                                                                    // Fixed/Amount: fixed value per day
                                                                                    $perDayCharge = $code['fine_value'];
                                                                                    $overdueAmount = $perDayCharge * $daysOverdue;
                                                                                }
                                                                            }
                                                                        }
                                                                ?>
                                                                        <div class="fee-code-chip">
                                                                            <div class="fee-code-chip-header">
                                                                                <span class="fee-code-chip-title">
                                                                                    <?= htmlspecialchars($code['fee_type_name'] ?? 'N/A') ?>
                                                                                </span>
                                                                                <span class="fee-code-chip-badge">
                                                                                    <?= $code['fee_code'] ?? 'N/A' ?>
                                                                                </span>
                                                                            </div>
                                                                            <div class="fee-code-chip-body">
                                                                                <div class="fee-code-chip-item">
                                                                                    <span class="fee-code-chip-label">Amount</span>
                                                                                    <span class="fee-code-chip-value amount">
                                                                                        Rs.
                                                                                        <?= number_format($code['amount'] ?? 0, 2) ?>
                                                                                    </span>
                                                                                </div>
                                                                                <div class="fee-code-chip-item">
                                                                                    <span class="fee-code-chip-label">Due Date</span>
                                                                                    <span class="fee-code-chip-value">
                                                                                        <?php if (!empty($code['due_day'])): ?>
                                                                                            <?php
                                                                                            $dueDay = (int)$code['due_day'];
                                                                                            $currentDay = (int)date('j');
                                                                                            $currentMonth = date('Y-m');
                                                                                            $lastDayOfMonth = (int)date('t');

                                                                                            // Adjust if due_day exceeds last day of current month
                                                                                            $actualDueDay = min($dueDay, $lastDayOfMonth);

                                                                                            // Check if overdue
                                                                                            $isOverdue = ($currentDay > $actualDueDay);

                                                                                            // Get suffix
                                                                                            $suffix = 'th';
                                                                                            if ($dueDay % 10 == 1 && $dueDay != 11) $suffix = 'st';
                                                                                            elseif ($dueDay % 10 == 2 && $dueDay != 12) $suffix = 'nd';
                                                                                            elseif ($dueDay % 10 == 3 && $dueDay != 13) $suffix = 'rd';
                                                                                            ?>
                                                                                            <?= $dueDay ?><?= $suffix ?>
                                                                                            <?php if ($isOverdue): ?>
                                                                                                <span
                                                                                                    class="fee-code-chip-overdue-label">Overdue</span>
                                                                                            <?php endif; ?>
                                                                                        <?php else: ?>
                                                                                            -
                                                                                        <?php endif; ?>
                                                                                    </span>
                                                                                </div>
                                                                                <div class="fee-code-chip-item">
                                                                                    <span class="fee-code-chip-label">Fine Rate</span>
                                                                                    <span class="fee-code-chip-value">
                                                                                        <?php if ($code['fine_type'] !== 'none'): ?>
                                                                                            <?= $code['fine_value'] ?>
                                                                                            <?= $code['fine_type'] === 'percentage' ? '%' : 'Rs.' ?>/day
                                                                                        <?php else: ?>
                                                                                            -
                                                                                        <?php endif; ?>
                                                                                    </span>
                                                                                </div>
                                                                                <div class="fee-code-chip-item">
                                                                                    <span class="fee-code-chip-label">Overdue
                                                                                        Amount</span>
                                                                                    <span
                                                                                        class="fee-code-chip-value <?= $overdueAmount > 0 ? 'overdue' : 'success' ?>">
                                                                                        <?php if ($overdueAmount > 0): ?>
                                                                                            Rs. <?= number_format($overdueAmount, 2) ?>
                                                                                            <div class="fee-code-chip-fine-detail">
                                                                                                (Rs.
                                                                                                <?= number_format($perDayCharge, 2) ?>/day ×
                                                                                                <?= $daysOverdue ?> days)
                                                                                            </div>
                                                                                        <?php else: ?>
                                                                                            -
                                                                                        <?php endif; ?>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                <?php else: ?>
                                                                    <div class="alert alert-info">
                                                                        <i class="ace-icon fa fa-info-circle"></i>
                                                                        No fee codes found
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>

                                                        <?php if ($payment_status === 'paid' && $balance_amount == 0 && !empty($structure['payment_details'])): ?>
                                                            <div class="alert alert-success payment-details-desktop"
                                                                style="margin-bottom: 15px; padding: 15px; border-left: 5px solid #28a745; background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);">
                                                                <div class="row">
                                                                    <div class="col-sm-12">
                                                                        <h5
                                                                            style="margin: 0 0 12px 0; color: #155724; font-weight: 700;">
                                                                            <i class="fa fa-check-circle-o"
                                                                                style="font-size: 18px;"></i>
                                                                            Payment Completed Successfully
                                                                            <span class="pull-right" style="font-size: 13px;">
                                                                                <i class="fa fa-list"></i>
                                                                                <?= count($structure['payment_details']) ?>
                                                                                Payment(s)
                                                                            </span>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                                <?php foreach ($structure['payment_details'] as $index => $payment): ?>
                                                                    <div
                                                                        style="<?= $index > 0 ? 'margin-top: 15px; padding-top: 15px; border-top: 2px dashed #28a745;' : '' ?>">
                                                                        <div class="row">
                                                                            <div class="col-sm-12" style="margin-bottom: 8px;">
                                                                                <strong style="color: #155724; font-size: 13px;">
                                                                                    <i class="fa fa-hashtag"></i> Payment
                                                                                    <?= $index + 1 ?>
                                                                                </strong>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row payment-details-mobile">
                                                                            <div class="col-sm-3 col-xs-12">
                                                                                <div
                                                                                    style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                                    <small
                                                                                        style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Receipt
                                                                                        Number</small>
                                                                                    <div
                                                                                        style="font-weight: 700; color: #28a745; font-size: 14px;">
                                                                                        <i class="fa fa-file-text-o"></i>
                                                                                        <?= htmlspecialchars($payment['receipt_number']) ?>
                                                                                    </div>
                                                                                    <form method="post"
                                                                                        action="<?= Url::to(['student/print-receipt-pdf']) ?>"
                                                                                        target="_blank" style="margin-top: 8px;">
                                                                                        <input type="hidden"
                                                                                            name="<?= Yii::$app->request->csrfParam ?>"
                                                                                            value="<?= Yii::$app->request->csrfToken ?>">
                                                                                        <input type="hidden" name="payment_id"
                                                                                            value="<?= $payment['payment_id'] ?>">
                                                                                        <button type="submit"
                                                                                            class="btn btn-xs btn-info"
                                                                                            style="width: 100%;">
                                                                                            <i class="fa fa-print"></i> Print Receipt
                                                                                        </button>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-2 col-xs-6">
                                                                                <div
                                                                                    style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                                    <small
                                                                                        style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Amount
                                                                                        Paid</small>
                                                                                    <div
                                                                                        style="font-weight: 700; color: #155724; font-size: 14px;">
                                                                                        <i class="fa fa-money"></i> Rs.
                                                                                        <?= number_format($payment['amount_paid'], 2) ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php if ($payment['fine_applied'] > 0): ?>
                                                                                <div class="col-sm-2 col-xs-6">
                                                                                    <div
                                                                                        style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                                        <small
                                                                                            style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Fine
                                                                                            Paid</small>
                                                                                        <div
                                                                                            style="font-weight: 700; color: #856404; font-size: 14px;">
                                                                                            <i class="fa fa-exclamation-triangle"></i> Rs.
                                                                                            <?= number_format($payment['fine_applied'], 2) ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                            <div class="col-sm-2 col-xs-6">
                                                                                <div
                                                                                    style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                                    <small
                                                                                        style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Payment
                                                                                        Date</small>
                                                                                    <div
                                                                                        style="font-weight: 700; color: #155724; font-size: 14px;">
                                                                                        <i class="fa fa-calendar"></i>
                                                                                        <?= date('d-M-Y', strtotime($payment['payment_date'])) ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-2 col-xs-6">
                                                                                <div
                                                                                    style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                                    <small
                                                                                        style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Payment
                                                                                        Mode</small>
                                                                                    <div
                                                                                        style="font-weight: 700; color: #155724; font-size: 14px;">
                                                                                        <i class="fa fa-credit-card"></i>
                                                                                        <?= ucfirst($payment['payment_mode']) ?>
                                                                                        <?php if (isset($payment['approval_status']) && $payment['approval_status'] === 'pending_approval'): ?>
                                                                                            <br>
                                                                                            <span class="label label-warning label-sm"
                                                                                                style="margin-top: 5px;">
                                                                                                <i class="fa fa-clock-o"></i> Pending
                                                                                                Approval
                                                                                            </span>
                                                                                        <?php endif; ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php if ($payment['discount_applied'] > 0): ?>
                                                                                <div class="col-sm-2 col-xs-6">
                                                                                    <div
                                                                                        style="padding: 8px; background: white; border-radius: 4px; margin-bottom: 8px;">
                                                                                        <small
                                                                                            style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Discount
                                                                                            Applied</small>
                                                                                        <div
                                                                                            style="font-weight: 700; color: #0c5460; font-size: 14px;">
                                                                                            <i class="fa fa-tag"></i> Rs.
                                                                                            <?= number_format($payment['discount_applied'], 2) ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                            <?php if (!empty($payment['remarks'])): ?>
                                                                                <div class="col-sm-12">
                                                                                    <div
                                                                                        style="padding: 8px; background: white; border-radius: 4px; margin-top: 5px;">
                                                                                        <small
                                                                                            style="color: #6c757d; font-size: 10px; text-transform: uppercase;">Remarks</small>
                                                                                        <div
                                                                                            style="font-style: italic; color: #495057; font-size: 13px;">
                                                                                            <i class="fa fa-comment-o"></i>
                                                                                            <?= htmlspecialchars($payment['remarks']) ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>

                                                                <?php if (isset($structure['overdue_days_to_first_payment']) && $structure['overdue_days_to_first_payment'] > 0 && isset($structure['calculated_overdue_fine']) && $structure['calculated_overdue_fine'] > 0): ?>
                                                                    <div class="row"
                                                                        style="margin-top: 15px; padding-top: 15px; border-top: 2px solid #28a745;">
                                                                        <div class="col-sm-12">
                                                                            <div
                                                                                style="padding: 10px; background: #fff3cd; border-radius: 4px; border-left: 4px solid #ffc107;">
                                                                                <strong style="color: #856404; font-size: 13px;">
                                                                                    <i class="fa fa-info-circle"></i> Fine Calculation:
                                                                                </strong>
                                                                                <p
                                                                                    style="margin: 5px 0 0 0; font-size: 12px; color: #856404;">
                                                                                    Calculated Fine: Rs.
                                                                                    <?= number_format($structure['calculated_overdue_fine'], 2) ?>
                                                                                    (<?= $structure['overdue_days_to_first_payment'] ?>
                                                                                    days
                                                                                    overdue from due date to 1st payment)
                                                                                    <?php if (isset($structure['fine_paid_amount']) && $structure['fine_paid_amount'] > 0): ?>
                                                                                        <br>✓ Collected: Rs.
                                                                                        <?= number_format($structure['fine_paid_amount'], 2) ?>
                                                                                    <?php endif; ?>
                                                                                    <?php if (isset($structure['remaining_fine']) && $structure['remaining_fine'] > 0): ?>
                                                                                        <br><span style="color: #d9534f;">⚠️ Pending: Rs.
                                                                                            <?= number_format($structure['remaining_fine'], 2) ?></span>
                                                                                    <?php endif; ?>
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="col-sm-4 col-xs-12">
                                                        <div class="alert alert-info">
                                                            <h5>Fee Summary</h5>
                                                            <div class="table-responsive-mobile">
                                                                <table class="table table-condensed fee-summary-table">
                                                                    <tr>
                                                                        <td>Gross Amount:</td>
                                                                        <td class="text-right"><strong>Rs.
                                                                                <?= number_format($gross_amount, 2) ?></strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Discount:</td>
                                                                        <td class="text-right text-success">- Rs.
                                                                            <?= number_format($discount_amount, 2) ?></td>
                                                                    </tr>
                                                                    <?php if (isset($waiver_amount) && $waiver_amount > 0): ?>
                                                                        <tr>
                                                                            <td>Waiver:</td>
                                                                            <td class="text-right text-success">- Rs.
                                                                                <?= number_format($waiver_amount, 2) ?></td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                    <tr class="info">
                                                                        <td><strong>Net Amount:</strong></td>
                                                                        <td class="text-right"><strong>Rs.
                                                                                <?= number_format($net_amount, 2) ?></strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="warning">
                                                                        <td>Fine Applied:</td>
                                                                        <td class="text-right"><strong>Rs.
                                                                                <?= number_format($totalOverdueForStructure, 2) ?></strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="info">
                                                                        <td><strong>Net Amount (After Fine):</strong></td>
                                                                        <td class="text-right"><strong>Rs.
                                                                                <?= number_format($net_amount + $totalOverdueForStructure, 2) ?></strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="success">
                                                                        <td>Paid Amount:</td>
                                                                        <td class="text-right"><strong>Rs.
                                                                                <?= number_format($paid_amount, 2) ?></strong>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="danger">
                                                                        <td><strong>Balance Due:</strong></td>
                                                                        <td class="text-right"><strong>Rs.
                                                                                <?= number_format($balance_amount, 2) ?></strong>
                                                                        </td>
                                                                    </tr>
                                                                    <?php if ($totalOverdueForStructure > 0): ?>
                                                                        <tr class="active">
                                                                            <td><strong>Total Payable (with Overdue):</strong></td>
                                                                            <td class="text-right">
                                                                                <strong style="color: #d9534f; font-size: 16px;">
                                                                                    Rs.
                                                                                    <?= number_format($balance_amount, 2) ?>
                                                                                </strong>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                    <?php if (isset($structure['calculated_overdue_fine']) && $structure['calculated_overdue_fine'] > 0): ?>
                                                                        <tr style="background-color: #fff3cd;">
                                                                            <td colspan="2" style="padding: 8px;">
                                                                                <small style="color: #856404;">
                                                                                    <i class="fa fa-info-circle"></i>
                                                                                    <strong>Calculated Fine (Due to 1st
                                                                                        Payment):</strong>
                                                                                    Rs.
                                                                                    <?= number_format($structure['calculated_overdue_fine'], 2) ?>
                                                                                    <?php if (isset($structure['overdue_days_to_first_payment']) && $structure['overdue_days_to_first_payment'] > 0): ?>
                                                                                        (<?= $structure['overdue_days_to_first_payment'] ?>
                                                                                        days
                                                                                        overdue)
                                                                                    <?php endif; ?>
                                                                                </small>
                                                                                <?php if (isset($structure['fine_paid_amount']) && $structure['fine_paid_amount'] > 0): ?>
                                                                                    <br>
                                                                                    <small style="color: #28a745;">
                                                                                        <i class="fa fa-check-circle"></i> Collected:
                                                                                        Rs.
                                                                                        <?= number_format($structure['fine_paid_amount'], 2) ?>
                                                                                    </small>
                                                                                <?php endif; ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                    <?php if (isset($structure['remaining_fine']) && $structure['remaining_fine'] > 0): ?>
                                                                        <tr style="background-color: #f8d7da;">
                                                                            <td colspan="2"
                                                                                style="padding: 8px; text-align: center;">
                                                                                <strong style="color: #d9534f;">
                                                                                    <i class="fa fa-warning"></i> Remaining Fine
                                                                                    Due: Rs.
                                                                                    <?= number_format($structure['remaining_fine'], 2) ?>
                                                                                </strong>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                </table>
                                                            </div>
                                                        </div>

                                                        <?php if (!empty($structure['latest_payment'])): ?>
                                                            <div class="alert alert-success payment-details-mobile-only"
                                                                style="margin-top: 15px; padding: 12px;">
                                                                <h5 style="margin: 0 0 10px 0; color: #3c763d;">
                                                                    <i class="fa fa-check-circle"></i> Latest Payment Details
                                                                    <form method="post"
                                                                        action="<?= Url::to(['student/print-receipt-pdf']) ?>"
                                                                        target="_blank" style="display: inline; float: right;">
                                                                        <input type="hidden"
                                                                            name="<?= Yii::$app->request->csrfParam ?>"
                                                                            value="<?= Yii::$app->request->csrfToken ?>">
                                                                        <input type="hidden" name="payment_id"
                                                                            value="<?= $structure['latest_payment']['payment_id'] ?>">
                                                                        <button type="submit" class="btn btn-xs btn-info">
                                                                            <i class="fa fa-print"></i> Print
                                                                        </button>
                                                                    </form>
                                                                </h5>
                                                                <table class="table table-condensed payment-details-table"
                                                                    style="margin-bottom: 0; font-size: 12px; width: 100%; table-layout: fixed;">
                                                                    <tr>
                                                                        <td style="width: 50%; border: none; padding: 4px 0;">
                                                                            <strong>Receipt #:</strong>
                                                                        </td>
                                                                        <td
                                                                            style="width: 50%; border: none; padding: 4px 0; word-wrap: break-word;">
                                                                            <span class="label label-success">
                                                                                <?= htmlspecialchars($structure['latest_payment']['receipt_number']) ?>
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 50%; border: none; padding: 4px 0;">
                                                                            <strong>Amount Paid:</strong>
                                                                        </td>
                                                                        <td
                                                                            style="width: 50%; border: none; padding: 4px 0; word-wrap: break-word;">
                                                                            Rs.
                                                                            <?= number_format($structure['latest_payment']['amount_paid'], 2) ?>
                                                                        </td>
                                                                    </tr>
                                                                    <?php if (isset($structure['latest_payment']['fine_applied']) && $structure['latest_payment']['fine_applied'] > 0): ?>
                                                                        <tr>
                                                                            <td style="width: 50%; border: none; padding: 4px 0;">
                                                                                <strong>Fine Paid:</strong>
                                                                            </td>
                                                                            <td
                                                                                style="width: 50%; border: none; padding: 4px 0; word-wrap: break-word;">
                                                                                Rs.
                                                                                <?= number_format($structure['latest_payment']['fine_applied'], 2) ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                    <?php if (isset($structure['latest_payment']['discount_applied']) && $structure['latest_payment']['discount_applied'] > 0): ?>
                                                                        <tr>
                                                                            <td style="width: 50%; border: none; padding: 4px 0;">
                                                                                <strong>Discount:</strong>
                                                                            </td>
                                                                            <td
                                                                                style="width: 50%; border: none; padding: 4px 0; color: #3c763d; word-wrap: break-word;">
                                                                                - Rs.
                                                                                <?= number_format($structure['latest_payment']['discount_applied'], 2) ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                    <tr>
                                                                        <td style="width: 50%; border: none; padding: 4px 0;">
                                                                            <strong>Payment Date:</strong>
                                                                        </td>
                                                                        <td
                                                                            style="width: 50%; border: none; padding: 4px 0; word-wrap: break-word;">
                                                                            <?= date('d-M-Y', strtotime($structure['latest_payment']['payment_date'])) ?>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="width: 50%; border: none; padding: 4px 0;">
                                                                            <strong>Payment Mode:</strong>
                                                                        </td>
                                                                        <td
                                                                            style="width: 50%; border: none; padding: 4px 0; word-wrap: break-word;">
                                                                            <span class="label label-info">
                                                                                <?= ucfirst($structure['latest_payment']['payment_mode']) ?>
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                    <?php if (!empty($structure['latest_payment']['remarks'])): ?>
                                                                        <tr>
                                                                            <td style="width: 50%; border: none; padding: 4px 0;">
                                                                                <strong>Remarks:</strong>
                                                                            </td>
                                                                            <td
                                                                                style="width: 50%; border: none; padding: 4px 0; font-style: italic; word-wrap: break-word;">
                                                                                <?= htmlspecialchars($structure['latest_payment']['remarks']) ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endif; ?>
                                                                </table>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="alert alert-info center">
                                    <i class="ace-icon fa fa-info-circle"></i> No fee structure found for this session.
                                </div>
                            <?php endif; ?>
                        </div><!-- #feeStructureContent -->
                    </div><!-- .fee-structure-container -->

                    <!-- Payment History -->
                    <div class="widget-box">
                        <div class="widget-header widget-header-green widget-header-flat">
                            <h4 class="widget-title lighter">
                                <i class="ace-icon fa fa-history"></i> Payment History
                            </h4>
                        </div>
                        <div class="widget-body">
                            <div class="widget-main">
                                <?php if (!empty($fee_payments)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Sr #</th>
                                                    <th>Payment Date</th>
                                                    <th>Receipt No</th>
                                                    <th>Fee Month</th>
                                                    <th>Fee Group</th>
                                                    <th>Fee Type</th>
                                                    <th>Amount Paid</th>
                                                    <th>Payment Mode</th>
                                                    <th>Transaction ID</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $payment_index = 1;
                                                foreach ($fee_payments as $payment):
                                                    $payment_date = $payment['payment_date'] ?? null;
                                                    $fee_month = $payment['fee_month'] ?? '';
                                                    $month_display = $fee_month ? date('F Y', strtotime($fee_month)) : 'N/A';
                                                    $receipt_number = $payment['receipt_number'] ?? 'N/A';
                                                    $fee_group_name = $payment['fee_group_name'] ?? 'N/A';
                                                    $fee_type_name = $payment['fee_type_name'] ?? ($payment['fee_code'] ?? 'N/A');
                                                    $amount_paid = floatval($payment['amount_paid'] ?? 0);
                                                    $payment_mode = $payment['payment_mode'] ?? 'N/A';
                                                    $transaction_id = $payment['transaction_id'] ?? 'N/A';
                                                    $status = $payment['status'] ?? 'success';
                                                ?>
                                                    <tr>
                                                        <td align="center"><?= $payment_index++ ?></td>
                                                        <td><?= $payment_date ? date('d M Y', strtotime($payment_date)) : 'N/A' ?>
                                                        </td>
                                                        <td><strong><?= htmlspecialchars($receipt_number) ?></strong>
                                                        </td>
                                                        <td><?= $month_display ?></td>
                                                        <td><?= htmlspecialchars($fee_group_name) ?></td>
                                                        <td><?= htmlspecialchars($fee_type_name) ?></td>
                                                        <td><strong class="green">Rs
                                                                <?= number_format($amount_paid, 2) ?></strong></td>
                                                        <td><?= htmlspecialchars($payment_mode) ?></td>
                                                        <td><?= htmlspecialchars($transaction_id) ?></td>
                                                        <td>
                                                            <span class="label label-success"><?= ucfirst($status) ?></span>
                                                        </td>
                                                        <td align="center">
                                                            <form method="post"
                                                                action="<?= Url::to(['student/print-receipt-pdf']) ?>"
                                                                target="_blank" style="display: inline;">
                                                                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>"
                                                                    value="<?= Yii::$app->request->csrfToken ?>">
                                                                <input type="hidden" name="payment_id"
                                                                    value="<?= $payment['payment_id'] ?>">
                                                                <button type="submit" class="btn btn-xs btn-info"
                                                                    title="Print Receipt">
                                                                    <i class="fa fa-print"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info center">
                                        <i class="ace-icon fa fa-info-circle"></i> No payment history found.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('.pay-online-btn').on('click', function(e) {
            e.preventDefault();

            var feeStructureId = $(this).data('fee-structure-id');
            var balanceAmount = $(this).data('balance-amount');
            var overdueFine = $(this).data('overdue-fine');
            var totalPayable = $(this).data('total-payable');

            // Show loading
            Swal.fire({
                title: 'Loading...',
                text: 'Fetching payment methods',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            // Make POST request to get payment gateways
            $.ajax({
                url: '<?= Url::to(['student/online-payment']) ?>',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    fee_structure_id: feeStructureId,
                    balance_amount: balanceAmount,
                    overdue_fine: overdueFine,
                    total_payable: totalPayable
                },
                success: function(response) {
                    Swal.close();

                    if (response.success && response.gateways && response.gateways
                        .length >
                        0) {
                        // Display payment methods in modal
                        showPaymentMethodsModal(response.gateways, {
                            fee_structure_id: feeStructureId,
                            balance_amount: balanceAmount,
                            overdue_fine: overdueFine,
                            total_payable: totalPayable
                        });
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Payment Methods',
                            text: response.message ||
                                'No payment methods are configured. Please contact administrator.'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load payment methods. Please try again.'
                    });
                }
            });
        });

        function showPaymentMethodsModal(gateways, paymentData) {
            var gatewayHtml = '<div style="text-align: center; margin-top: 20px;">';
            gatewayHtml +=
                '<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px;">';

            gateways.forEach(function(gateway) {
                gatewayHtml += '<div class="gateway-card" data-gateway-id="' + gateway.id +
                    '" style="';
                gatewayHtml +=
                    'border: 2px solid #e0e0e0; border-radius: 8px; padding: 20px; cursor: pointer; ';
                gatewayHtml +=
                    'transition: all 0.3s ease; background: white; text-align: center;" ';
                gatewayHtml +=
                    'onmouseover="this.style.borderColor=\'#667eea\'; this.style.boxShadow=\'0 4px 12px rgba(102, 126, 234, 0.2)\';" ';
                gatewayHtml +=
                    'onmouseout="this.style.borderColor=\'#e0e0e0\'; this.style.boxShadow=\'none\';">';
                gatewayHtml += '<div style="font-size: 48px; margin-bottom: 10px; color: ' + (
                    gateway
                    .color || '#667eea') + ';">';
                gatewayHtml += '<i class="fa ' + (gateway.icon || 'fa-credit-card') + '"></i>';
                gatewayHtml += '</div>';
                gatewayHtml +=
                    '<div style="font-weight: 600; font-size: 16px; color: #333; margin-bottom: 5px;">' +
                    gateway.name + '</div>';
                gatewayHtml += '<div style="font-size: 12px; color: #666;">' + (gateway
                        .description ||
                        '') +
                    '</div>';
                gatewayHtml += '</div>';
            });

            gatewayHtml += '</div></div>';

            Swal.fire({
                title: '<strong style="font-size: 18px;">Select Payment Method</strong>',
                html: gatewayHtml,
                showCancelButton: true,
                confirmButtonText: 'Proceed',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                width: '700px',
                didOpen: function() {
                    // Remove any existing click handlers
                    $('.gateway-card').off('click');

                    // Add click handler for gateway cards
                    $('.gateway-card').on('click', function() {
                        var $card = $(this);
                        var gatewayId = $card.data('gateway-id');

                        // Remove selection from all cards
                        $('.gateway-card').css({
                            'border-color': '#e0e0e0',
                            'background': 'white',
                            'transform': 'scale(1)'
                        });

                        // Add selection to clicked card
                        $card.css({
                            'border-color': '#667eea',
                            'background': '#f0f2ff',
                            'transform': 'scale(1.02)'
                        });

                        // Store selected gateway
                        $('.swal2-confirm').data('selected-gateway', gatewayId);
                    });
                },
                preConfirm: function() {
                    var selectedGateway = $('.swal2-confirm').data('selected-gateway');
                    if (!selectedGateway) {
                        Swal.showValidationMessage('Please select a payment method');
                        return false;
                    }
                    return selectedGateway;
                }
            }).then(function(result) {
                if (result.isConfirmed && result.value) {
                    // Test gateway and redirect
                    testGatewayAndRedirect(result.value, paymentData);
                }
            });
        }

        function testGatewayAndRedirect(gatewayId, paymentData) {
            Swal.fire({
                title: 'Testing Gateway...',
                text: 'Please wait while we verify the payment gateway',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            // Test gateway status
            $.ajax({
                url: '<?= Url::to(['student/test-gateway']) ?>',
                type: 'POST',
                data: {
                    _csrf: '<?= Yii::$app->request->getCsrfToken() ?>',
                    gateway: gatewayId
                },
                success: function(response) {
                    if (response.success) {
                        // Redirect to payment page
                        var redirectUrl = '<?= Url::to(['student/online-payment']) ?>';
                        var form = $('<form>', {
                            'method': 'POST',
                            'action': redirectUrl
                        });

                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': '_csrf',
                            'value': '<?= Yii::$app->request->getCsrfToken() ?>'
                        }));

                        form.append($('<input>', {
                            'type': 'hidden',
                            'name': 'gateway',
                            'value': gatewayId
                        }));

                        $.each(paymentData, function(key, value) {
                            form.append($('<input>', {
                                'type': 'hidden',
                                'name': key,
                                'value': value
                            }));
                        });

                        $('body').append(form);
                        form.submit();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gateway Unavailable',
                            text: response.message ||
                                'The selected payment gateway is not available. Please try another method.'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to test gateway. Please try again.'
                    });
                }
            });
        }
    });

    // Fee Filters Function - Load from backend
    function applyFeeFilters() {
        const selectedMonth = document.getElementById('filter-month').value;
        const selectedStatus = document.getElementById('filter-status').value;

        // Show loading overlay
        const loadingOverlay = document.getElementById('feeLoadingOverlay');
        const feeContent = document.getElementById('feeStructureContent');

        if (loadingOverlay) {
            loadingOverlay.classList.add('active');
        }

        // Build query parameters
        const params = new URLSearchParams(window.location.search);

        if (selectedMonth) {
            params.set('filter_month', selectedMonth);
        } else {
            params.delete('filter_month');
        }

        if (selectedStatus) {
            params.set('filter_status', selectedStatus);
        } else {
            params.delete('filter_status');
        }

        // AJAX request to load filtered data
        fetch(window.location.pathname + '?' + params.toString(), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                // Parse the response and extract fee structure content
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.querySelector('#feeStructureContent');

                if (newContent && feeContent) {
                    // Replace content
                    feeContent.innerHTML = newContent.innerHTML;

                    // Hide loading overlay
                    if (loadingOverlay) {
                        loadingOverlay.classList.remove('active');
                    }

                    // Smooth scroll to results on mobile
                    if (window.innerWidth <= 768) {
                        const firstFeeItem = document.querySelector('.fee-structure-item');
                        if (firstFeeItem) {
                            firstFeeItem.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }

                    // Update URL without page reload
                    const newUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
                    window.history.pushState({}, '', newUrl);
                }
            })
            .catch(error => {
                console.error('Error loading filtered data:', error);

                // Hide loading overlay
                if (loadingOverlay) {
                    loadingOverlay.classList.remove('active');
                }

                // Show error message
                if (feeContent) {
                    const errorMsg = '<div class="alert alert-danger">' +
                        '<i class="ace-icon fa fa-exclamation-triangle"></i> ' +
                        'Failed to load fee records. Please try again.' +
                        '</div>';
                    feeContent.innerHTML = errorMsg;
                }
            });
    }

    // Clear filters on page load
    document.addEventListener('DOMContentLoaded', function() {
        const monthInput = document.getElementById('filter-month');
        const statusSelect = document.getElementById('filter-status');

        if (monthInput) monthInput.value = '';
        if (statusSelect) statusSelect.value = '';
    });

    // Apply filters on Enter key
    document.getElementById('filter-month')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyFeeFilters();
        }
    });
</script>