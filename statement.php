<?php
session_start();

include "../db.php";
include "../inv.php";
$connn = Yii::$app->getDb();
if (empty($_SESSION['user_array']['id'])) {
    echo '<div style="text-align: center; margin-top: 2.5rem;">
            <a href="https://cgrems.com/ch/web/index.php" 
               style="color: white; background: #007BFF; padding: 8px 12px; 
               text-decoration: none; border-radius: 4px; display: inline-block;">
               Please Login
            </a>
        </div>';


    header("Location:https://cgrems.com/ch/web/index.php");
    exit();
}
?><?php
    $installment = '0';
    $is = 0;
    $sql = "SELECT DISTINCT(remarks) FROM payment_plan WHERE pfor = 2 AND remarks LIKE 'installment%'";
    $res = $connn->createCommand($sql)->queryAll();
    $selected = '';
    $myString = $_REQUEST['post_parameters'];
    $myString = preg_replace("/'/", '', $myString);
    $myArray = explode(',', $myString);
    //print_r($myArray);exit;

    foreach ($res as $row) {  //echo $row['remarks'];
        if (isset($_REQUEST['post_parameters']) && !empty($_REQUEST['post_parameters'])) {
            if (in_array($row['remarks'], $myArray)) {
                $is = 1;
            } else {
                if ($is == 0) {
                    $installment = "'" . $row['remarks'] . "'";
                }
            }
        }
    } ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv='Content-Type' content='text/html; charset=UTF-8' />
    <title>Account Statement Letter</title>
    <link rel='stylesheet' type='text/css' href='css/style.css' />
    <link rel='stylesheet' type='text/css' href='css/print.css' media="print" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet">
</head>
<style>
    body {
        font-family: arial !important;
    }

    table td {
        font-size: 13px !important;
    }

    .company_detail p {
        font-size: 10px;
        line-height: 13px;
    }

    table td,
    table th {
        font-size: 12px !important;
        line-height: 13px;
    }

    /*#footer {*/
    /*    position: fixed;*/
    /*    bottom: 1;*/
    /*    width: 100%;*/
    /*}*/
</style>

<body style="background-color: aliceblue;">
    <?php
    $am1  = "SELECT sum(payment.amount1) as amount1,payment.referanceid as ref From payment 
        left join payment py on (payment.sid=py.id)
        where payment.sid > 0 AND payment.amount1 != '' AND payment.remarks != 'Discount' and py.party is NULL group by payment.referanceid";
    $amr1 = $connn->createCommand($am1)->queryAll();

    function findin($amr1, $ref, $value)
    {
        $keys = 0;
        foreach ($amr1 as $key) {
            if ($key[$ref] == $value) {
                $keys = $key;
            }
        }
        return $keys;
    }
    $where = '';
    $where1 = '';
    if (isset($_REQUEST['post_parameters']) && !empty($_REQUEST['post_parameters'])) {

        $where1 .= " and payment_plan.remarks IN (" . $installment . " )";
        $where .= " AND payment_plan.remarks in (" . $_REQUEST['post_parameters'] . ")";
    } else {
        $where .= " AND payment_plan.remarks LIKE 'installment%'";
    }


    $ms = "SELECT * FROM config";
    $m = $conn->query($ms);
    $s = $m->fetch_assoc();

    if ($_REQUEST['page'] == 0) {
        $start = $_REQUEST['page'];
    } else {
        $start = $_REQUEST['page'] * 300;
    }
    $limit = 300; //echo 123;exit;


    $sql1e = "SELECT memberplot.id as mpid,vid FROM payment_plan 
        left join accounts on (accounts.id=payment_plan.referanceid) 
        left join memberplot on (memberplot.id=accounts.ref) 
        left join members on (memberplot.member_id=members.id)
        WHERE 1 = 1 $where1 and memberplot.id>0 and accounts.type=1 and paid = amount
        group by payment_plan.vid   ORDER BY members.cnic";
    $result11e = $conn->query($sql1e);
    // echo count($result11e);
    $mcAe = [];
    while ($mc_re = $result11e->fetch_assoc()) {
        $mcAe[] = $mc_re['mpid'];
    }
    $btb = implode(',', $mcAe);
    if ($btb == '') {
        $btb = '0';
    }


    $sql11 = "SELECT memberplot.id as mpid,payment_plan.amount,payment_plan.paid FROM payment_plan 
        left join accounts on (accounts.id=payment_plan.referanceid) 
        left join memberplot on (memberplot.id=accounts.ref) 
        left join members on (memberplot.member_id=members.id)
        WHERE 1=1 $where and memberplot.id in (" . $btb . ")and accounts.type=1 and paid!=amount group by payment_plan.vid ORDER BY members.cnic limit $start,$limit;";
    $result11 = $conn->query($sql11);

    $mcA = [];
    $counts = 0;
    while ($mc_r = $result11->fetch_assoc()) {
        $mcA[] = $mc_r['mpid'];
    }
    $bt = implode(',', $mcA);

    if ($bt == '') {
        $bt = '0';
    }
    //echo (sizeof($mcAe)-sizeof($mcA));
    $mc_sql = "SELECT * FROM cancelplot";
    $mc_cmd = $conn->query($mc_sql);
    $mcArr = [];
    while ($mc_res = $mc_cmd->fetch_assoc()) {
        $mcArr[] = $mc_res['plot_id'];
    }
    $mcLis = implode(',', $mcArr);
    if ($mcLis == '') {
        $mcLis = '0';
    }

    $member12 = "SELECT *, p.id AS pid,accounts.id as aid,mp.id as msid,mp.modify_date as cdate,mp.create_date as cr_date, members.name AS member_name,
        ip.account_id AS ins_accId,p.atype,sec.sector_name as sector_name,p.type as plottype
        FROM memberplot mp 
        left join members on(members.id=mp.member_id)
        LEFT JOIN plots p ON (p.id = mp.plot_id)
        JOIN sectors sec ON (p.sector=sec.id)
        LEFT JOIN projects pro ON (pro.id = p.project_id)
        LEFT JOIN size_cat sc ON (sc.id = p.size2)
        JOIN installment_plan ip ON (ip.id = mp.insplan)
        left join accounts on (accounts.ref=mp.id and accounts.type=1)
        JOIN relations mem_rel ON (mem_rel.RelationsID = members.title)
        WHERE mp.status='Approved'  AND can_receive_letter = 1  AND members.country_id = '1' AND mp.id in ($bt) ORDER BY members.cnic ASC";
    //  LIMIT 10
    $result12 = $conn->query($member12);

    $cat_sql = "SELECT c.title, cp.plot_id FROM cat_plot cp
        LEFT JOIN categories c ON (c.id = cp.cat_id)
        GROUP BY cp.plot_id";
    $cat_res = $connn->createCommand($cat_sql)->queryAll();
    // while($members = $result12->fetch_assoc()){

    //         $catArr = [];
    //         $categories = findin($cat_res, 'plot_id', $members['pid']);
    //         if(is_array($categories)){
    //             foreach ( $categories as $category ) {
    //             $catArr[] = $category;
    //             // print_r($category);
    //             }

    //         } else{
    //             // print_r($categories); echo $members['app_no']; echo '<br><br>';
    //         }
    //         print_r( $catArr); echo $members['app_no']; echo '<br><br>';

    //         // $categories_list = implode ( ',' , $catArr );

    //     // $paid= findin($amr1, 'ref', $members['aid']);
    // }
    // exit;
    // $conn->query("TRUNCATE TABLE surcharge");

    while ($members = $result12->fetch_assoc()) {

        // $sql_rel  ="SELECT * FROM relations WHERE RelationsID = '".$members['title']."'";
        // $sqlrel = $conn->query($sql_rel);
        // $rel = $sqlrel->fetch_assoc();

        $acc = "SELECT * FROM accounts where ref='" . $members['msid'] . "' AND type = 1";
        $resultacc = $conn->query($acc);
        $acc1 = $resultacc->fetch_assoc();

        $ts = "SELECT SUM(amount) as amount FROM surcharge where ms_id='" . $members['msid'] . "'";
        $resultts = $conn->query($ts)->fetch_assoc();

        $associate_sql = "SELECT m.name, m.sodowo, m.cnic as cnic,mem_rel.Relations AS mem_relation FROM associates ass
            JOIN members m ON (m.id = ass.mid)
            JOIN relations mem_rel ON (mem_rel.RelationsID = m.title)
            WHERE ass.msid = '" . $members['msid'] . "'";
        $associate_cmd = $conn->query($associate_sql);
        $associate_res = $associate_cmd->fetch_assoc();

        $oc_sql  = "SELECT SUM(amount) AS total_other_charges FROM payment 
            WHERE referanceid='" . $acc1['id'] . "' AND pfor = 2 AND remarks != 'Discount' AND party IS NOT NULL";
        $oc_cmd = $conn->query($oc_sql);
        $oc_res = $oc_cmd->fetch_assoc();
        $_REQUEST['id'] = $members['msid'];
        // $membersql  = "SELECT *,members.image as memimage1,nexttokeen.id as nid,relations.relations as relname, members.acc_no as cg_nominee_name from  nexttokeen 
        // Left JOIN members ON members.id=nexttokeen.mid
        // Left JOIN relations ON (relations.RelationsID=members.title)
        // left join tbl_city c on members.city_id=c.id 
        // where msid='".$_REQUEST['id']."'";
        // $ntkk = $conn->query($membersql);

        // $sql_member= "SELECT * FROM memberplot mp Join members m on mp.member_id=m.id
        // where mp.id='".$_REQUEST['id']."' ";
        // $resultmem = $conn->query($sql_member);
        // $result_members = $resultmem->fetch_assoc();
        // $sql_plotinfo  = "SELECT *, p.id AS pid FROM plots p
        // LEFT JOIN projects proj on p.project_id=proj.id 

        // WHERE p.id='".$members['plot_id']."'";
        // $resultplot = $conn->query($sql_plotinfo);

        // $result_plotinfo = $resultplot->fetch_assoc();
        if ($members['price'] == '') {
            $members['price'] = 0;
        }

        // $am1  = "SELECT sum(payment.amount1) as amount1 From payment 
        // left join payment py on (payment.sid=py.id)
        // where payment.referanceid='".$members12['aid']."' AND payment.pfor = 1 AND payment.amount1 != '' AND payment.remarks != 'Discount' and py.party is NULL";
        // $amr1 = $conn->query($am1);

        //   $amre1 = $amr1->fetch_assoc();
        $paidamount = 0;

        $paid = findin($amr1, 'ref', $members['aid']);
        if (isset($paid['amount1']) && $paid['amount1'] > 0) {
            $paidamount = $paid['amount1'];
        }
        // print_r($paid); exit;

        $plot = 'N/A';
        $block = 'N/A';
        if (isset($members['plot_detail_address']) && $members['plot_detail_address'] != '' && $members['plottype'] == 'Plot') {
            $plot = $members['plot_detail_address'];
        }

        if (isset($members['sector_name']) && $members['sector_name'] != 'Later' && $members['sector_name'] != '') {
            $block = $members['sector_name'];
        }

        $categories = findin($cat_res, 'plot_id', $members['pid']);

        $categories_list = 'N/A';
        if (!empty($categories)) {
            $catArr = [];
            foreach ($categories as $category) {
                $catArr[] = $category;
            }

            $categories_list = implode(',', $catArr);
            $parts = explode(',', $categories_list);
            $categories_list = $parts[0];
        }


    ?>

        <?php if ($_REQUEST['type'] == 1) {
            $counts++; ?>
            <div id="page-wrap" style="background-color:#FFFFFF;page-break-after: always;">
                <br><br>

                <div style="min-height: 400px; padding: 10px; page-break-after: always; padding-left: 40px; padding-right: 40px;">
                    <div>
                        <div style="width:16%;float: left; padding-bottom: 5px;">
                            <img src="../img/<?php echo $s['logo']; ?>" style="margin-top: -19px !important;" alt="logo" width="100px;" />
                        </div>
                        <div style="width:50%;float: left;  padding-bottom: 15px;">
                            <p style="font-size: 25px; font-weight:bold;"> <?php echo $s['companyname']; ?> </p>
                            <p style="font-size: 20px;"> <?php echo $s['adrress']; ?> </p>
                            <!--<p style="font-size: 15px;"> <?php //echo $s['email'].', '.$s['phonenumber']; 
                                                                ?>-->
                            <b>
                            </b>
                            </p>
                        </div>
                        <div style="width:30%;float: left;padding-bottom: 15px;"> <span> MS # : </span>
                            <span style="color:#353535;"><?php echo $members['plotno']; ?></span>
                            <hr />
                            <span> Registration # : </span>
                            <span style="color:#353535;"><?php echo $members['app_no']; ?></span>
                            <hr />
                            <span> Dated : </span>
                            <span style="color:#353535;"><?php echo date("d M Y"); ?></span>

                            <hr />
                        </div>
                    </div>
                    </br></br>
                    <div style="clear:both;"></div>
                    <div>
                        <?php
                        $total_discount = 0;
                        $total_extra = 0;
                        if (!empty($members['discount']) && $members['discount'] != '') {
                            $total_discount = $members['discount'];
                        }
                        if (!empty($members['extra']) && $members['extra'] != '') {
                            $total_extra = $members['extra'];
                        }

                        /*Spliting Address into multiple Lines*/
                        $address_string = $members['address'];
                        $address_words = explode(" ", $address_string);
                        $address_output = "";

                        for ($i = 0; $i < count($address_words); $i++) {
                            $address_output .= $address_words[$i] . " ";
                            if (($i + 1) % 15 == 0) {
                                $address_output .= "<br>";
                            }
                        }
                        $member_phone = '';
                        if (!empty($members['phone']) && $members['phone'] != '') {
                            $member_phone = $members['phone'];
                        } else {
                            $member_phone = 'N/A';
                        }
                        if ($members['net'] == 0) {
                            $members['net'] = 1;
                        }

                        if (!empty($associate_res)) {
                            $htmlmembers = '
                            <table style="width: 100%;">';
                        } else {
                            $htmlmembers = '
                            <table style="width: 48%;">';
                        }
                        $htmlmembers .= '
                        <tr>
                            <th style="width:44%; border:1px solid black; color:Black; text-align:left;"> <h3>Member Details</h3></th>';
                        if (!empty($associate_res)) {
                            $htmlmembers .= '
                            <th style="width:49%; border:1px solid black; color:Black; text-align:left;"> <h3>Associate Member Details</h3></th>';
                        }
                        $htmlmembers .= '
                        </tr>
                    </table>
                    <div style="width:48%;float: left;font-size: 13px; ">
                        <table style="width: 100% !important;">
                            <tr>
                                <td style="width: 30%; border: 0px !important;"><b>Name:</b></td>
                                <td style="width: 70%; border: 0px !important;">' . $members['member_name'] . '</td>
                            </tr>
                            <tr>
                                <td style="width: 30%; border: 0px !important;"><b>' . $members['Relations'] . ' Name:</b></td>
                                <td style="width: 70%; border: 0px !important;">' . $members['sodowo'] . '</td>
                            </tr>
                            <tr>
                                <td style="width: 30%; border: 0px !important;"><b>CNIC:</b></td>
                                <td style="width: 70%; border: 0px !important;">' . $members['cnic'] . '</td>
                            </tr>
                            <tr>
                                <td style="width: 30%; border: 0px !important;"><b>Address:</b></td>
                                <td style="width: 70%; border: 0px !important;">' . $address_output . '</td>
                            </tr>
                            <tr>
                                <td style="width: 30%; border: 0px !important;"><b>Phone No:</b></td>
                                <td style="width: 70%; border: 0px !important;">' . $member_phone . '</td>
                            </tr>
                        </table>
                    </div>
                        ';
                        if (!empty($associate_res)) {
                            $htmlmembers .= '
                                <div style="margin-right: 10px;width: 50%;float: left;margin-top: -30px; padding-bottom: 15px;font-size: 13px;">
                                    <table style="width: 100% !important;">
                                        <tr>
                                            <td width="30%" style=" border: 0px !important;"><b>Name:</b></td>
                                            <td width="70%"style=" border: 0px !important;">' . $associate_res['name'] . '</td>
                                        </tr>
                                        <br>
                                        <tr>
                                            <td width="30%" style=" border: 0px !important;"><b>' . $associate_res['mem_relation'] . ' Name:</b></td>
                                            <td width="70%"style=" border: 0px !important;">' . $associate_res['sodowo'] . '</td>
                                        </tr>
                                        <br>
                                        <tr>
                                            <td width="30%" style=" border: 0px !important;"><b>CNIC:</b></td>
                                            <td width="70%"style=" border: 0px !important;">' . $associate_res['cnic'] . '</td>
                                        </tr>
                                    </table>
                                    
                                        
                                    
                                </div>';
                        }
                        if (isset($_REQUEST['sub_type'])) {
                            $plot = '<b style="color:red;font-size:20px;">Deallocated</b>';
                            $block = "N/A";
                            $categories_list = "N/A";
                        }

                        $htmlmembers .= '
                    <br>
                    
                    <table style="width: 100%;">
                        <tr>
                            <td style="width:47%;" ><h3>File Details</h3> </td>
                            <td colspan="4" border-left: 3px solid"><h3>Financial Details</h3> </td>
                        </tr>
                    </table>
                    
                    <div style="width:48%;float: left;  padding-bottom: 15px; font-size: 13px;">
                        <table style="width: 100% !important;">
                            <tr>
                                <td style="width: 30%; border: 0px !important;"><b>Size:</b></td>
                                <td style="width: 70%; border: 0px !important;">' . $members['size'] . '</td>
                            </tr>';


                        $check_plotno = "SELECT * FROM payment_plan WHERE vid = '" . $members['msid'] . "' 
                                            AND referanceid = ( SELECT id FROM accounts WHERE ref = '" . $members['msid'] . "'  AND type = 1 LIMIT 1 ) 
                                            AND remarks LIKE 'Installment 8' and amount<=paid
                                            ";
                        // echo $check_plotno;
                        $check_plotno_res = $conn->query($check_plotno)->fetch_assoc();

                        if (!isset($members['plottype']) && $members['plottype'] != 'Plot') {
                            $htmlmembers .= '<td style="width: 12%; border: 0px !important;"><b> Plot #:</b></td>
                                            <td style="width: 88%; border: 0px !important;"><span style="color: red">N/A</span></td>
                                        </tr><tr>
                                        <td style="width: 30%; border: 0px !important;"><b>Block:</b></td>
                                        <td style="width: 70%; border: 0px !important;">N/A</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 30%; border: 0px !important;"><b>Category:</b></td>
                                        <td style="width: 70%; border: 0px !important;">N/A</td>
                                    </tr>
                                    <tr>
                                        <td style="width: 30%; border: 0px !important;"><b>Type:</b></td>
                                        <td style="width: 70%; border: 0px !important;">N/A</td>
                                    </tr>';
                        } else {
                            if (!empty($check_plotno_res)) {
                                $plot = $members['plot_detail_address'] ?? 'N/A';
                                if (!$plot) $plot = "N/A";
                                $htmlmembers .= '
                                        <td style="width: 12%; border: 0px !important;"><b> Plot #:</b></td>
                                                <td style="width: 88%; border: 0px !important;">' . $plot . '</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; border: 0px !important;"><b>Block:</b></td>
                                            <td style="width: 70%; border: 0px !important;">' . $block . '</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; border: 0px !important;"><b>Category:</b></td>
                                            <td style="width: 70%; border: 0px !important;">' . $categories_list . '</td>
                                        </tr>
                                        <tr>
                                            <td style="width: 30%; border: 0px !important;"><b>Type:</b></td>
                                            <td style="width: 70%; border: 0px !important;">' . $members['atype'] . '</td>
                                        </tr>';
                            } else {
                                $htmlmembers .= '
                                        <td style="width: 12%; border: 0px !important;"><b> Plot #:</b></td>
                                                <td style="width: 88%; border: 0px !important;">Deallocate</td>
                                        </tr>';
                            }
                        }



                        $htmlmembers .= '
                            </table>
                    </div>




                    <div style="margin-right: 10px;width: 50%;float: left; font-size: 13px;">
                    
                        <table style="width: 100% !important;">
                            <tr>
                                <td style="width: 35%; border: 0px !important;"><b>File Amount:</b></td>
                                <td style="width: 65%; border: 0px !important;">' . number_format($members['up'], 0) . '</td>
                            </tr>
                            <tr>
                                <td style="width: 35%; border: 0px !important;"><b>Paid Amount:</b></td>
                                <td style="width: 65%; border: 0px !important;">' . number_format($paidamount, 0) . ' (' . number_format((($paidamount / $members['net']) * 100), 0) . '%)</td>
                            </tr>
                            <tr>
                                <td style="width: 35%; border: 0px !important;"><b>Remaining Amount:</b></td>
                                <td style="width: 65%; border: 0px !important;">' . number_format(($members['net'] - $paidamount), 0) . '</td>
                            </tr>
                             <!--SURCHARGE_PLACEHOLDER-->
                             
                            <tr>
                                <td style="width: 35%; border: 0px !important;"><b>Discount <small>(on Remaining Amount)</small></b></td>
                                <td style="width: 65%; border: 0px !important;">' . number_format($total_discount, 0) . '</td>
                            </tr>
                            <tr>
                                <td style="width: 35%; border: 0px !important;"><b>Other Charges:</b></td>
                                <td style="width: 65%; border: 0px !important;">' . number_format((int)$oc_res['total_other_charges']) . '</td>
                            </tr>
                            
                        </table>
                    </div>
                    ';
                        echo $htmlmembers;

                        ?>
                        <div>
                            <div style="clear:both"></div>
                            <?php $html = '
                        <table id="items" style="margin: 0 0 0 0;">
                            <tr>
                                <td ><h3>Installment Details</h3> </td>
                            </tr>
                        </table>
                        
                        <table class="table table-striped table-new table-bordered">
                            <thead >
                                <tr>
                                    <th style="text-align:center; font-weight:bold;" rowspan="2" width="6%">Sr No.</th>
                                    <th style="text-align:center; font-weight:bold;" rowspan="2" width="10%">Due Date</th>
                                    <th style="text-align:center; font-weight:bold;" rowspan="2" width="10%">Due Amount</th>
                                    <th style="text-align:center; font-weight:bold;" colspan="1" width="12%">Paid Amount</th>
                                    <th style="text-align:center; font-weight:bold;" colspan="1" width="12%">Paid Date</th>
                                    <th style="text-align:center; font-weight:bold;" colspan="1" width="12%">Receipt No</th>
                                    <th style="text-align:center; font-weight:bold;" rowspan="2" width="12%">Balance</th>
                                    <th style="align="center" width="11%"><b>Surcharge</b></th>
                                    <th style="text-align:center; font-weight:bold;" rowspan="2" width="15%">Narration</th>
                                </tr>
                            </thead>
                            <tbody>';

                            $paidam = $paidamount;

                            $connection = Yii::$app->db;

                            $tno = $members['ins_accId'];
                            $insplan = $members['tno'];
                            $insert = 0;
                            $arr = array();
                            $create = date('Y-m-d', strtotime($members['cdate']));
                            $instalno = 0;
                            $lab = 0;
                            $tins = 0;
                            $tdue_am = 0;
                            $ids = array();
                            // $rem=$net;
                            $totaldue = 0;
                            $totalpaid = 0;
                            $td = 0;
                            $tc = 0;
                            $i = 0;
                            $total_fine = 0;
                            do {
                                $balance = 0;
                                $lab++;
                                $instalno++;
                                $insert++;

                                $nids = implode(",", $ids);

                                $where = '';

                                if (!empty($nids)) {
                                    $where = " AND payment.id NOT IN ($nids)";
                                }

                                $date = array();
                                $amount = array();
                                $receipt = array();
                                $vtype = array();
                                $ids1 = array();

                                $due_am = $members[$instalno];
                                $due_am1 = $members[$instalno];
                                $i++;
                                $reciept = '';
                                $am = 0;
                                $sqlpayment  = "SELECT payment.id as tid,receipt,amount1,payment.date,vtype from payment
            JOIN transaction ON (transaction.id=payment.vid)
            where amount1>0  AND referanceid='" . $acc1['id'] . "'  AND jvid>0 $where ORDER BY payment.date ASC";
                                $resultp = $conn->query($sqlpayment);
                                while ($row = $resultp->fetch_assoc()) {
                                    $chk_am = $row['amount1'] - $tdue_am;
                                    if ($due_am1 < $chk_am && $chk_am > 0) {
                                        $am = $due_am1;
                                        $reciept = $row['receipt'];
                                        $tdue_am = $tdue_am + $am;
                                        array_push($date, $row['date']);
                                        array_push($amount, $am);
                                        array_push($receipt, $row['receipt']);
                                        array_push($vtype, $row['vtype']);
                                        array_push($ids1, $row['tid']);
                                        break;
                                    } else if ($due_am1 > $chk_am && $chk_am > 0) {
                                        $rem = 0;
                                        $am = $chk_am;
                                        $ids[] = $row['tid'];
                                        $reciept = $row['receipt'];
                                        $tdue_am = 0;
                                        $due_am1 = $due_am1 - $am;
                                        array_push($date, $row['date']);
                                        array_push($amount, $am);
                                        array_push($receipt, $row['receipt']);
                                        array_push($vtype, $row['vtype']);
                                        array_push($ids1, $row['tid']);
                                    } else if ($due_am1 == $chk_am && $chk_am > 0) {
                                        $rem = 0;
                                        $am = $chk_am;
                                        $ids[] = $row['tid'];
                                        $reciept = $row['receipt'];
                                        $tdue_am = 0;
                                        $due_am1 = $due_am1 - $am;
                                        array_push($date, $row['date']);
                                        array_push($amount, $am);
                                        array_push($receipt, $row['receipt']);
                                        array_push($vtype, $row['vtype']);
                                        array_push($ids1, $row['tid']);
                                        break;
                                    }
                                }
                                $amountpins = 0;
                                $td += $due_am;

                                if ($insert == 1) {
                                    $create = $members['cr_date'];
                                } else if ($insert == 2) {
                                    $create = date('Y-m-d', strtotime($members['cdate']));
                                }
                                $html .= '
                                <tr>
                                    <td align="center" style=" ">' . $i . '</td>
                                    <td align="right">' . date('d-m-Y', strtotime($create)) . '</td>
                                    <td align="right">' . number_format($due_am) . '</td>';
                                $html .= '<td align="right" style=" border: 1px solid black;" width="11%">';
                                for ($k = 0; $k < sizeof($amount); $k++) {
                                    if (!empty($amount[$k])) {
                                        $html .= number_format($amount[$k]) . '<br>';
                                        $amountpins = $amountpins + $amount[$k];
                                    }
                                }
                                $html .= '</td>';
                                $html .= '<td align="right" style=" border: 1px solid black;" width="11%">';
                                for ($k = 0; $k < sizeof($date); $k++) {
                                    if (!empty($date[$k])) {
                                        $html .= date('d-m-Y', strtotime($date[$k])) . '<br>';
                                    }
                                }
                                $html .= '</td>';
                                $html .= '<td align="right" style=" border: 1px solid black;" width="11%">';
                                // for ( $k = 0; $k < sizeof($receipt); $k++ ) 
                                // {
                                //     if(!empty($receipt[$k]))
                                //     { 
                                //         $vno='';

                                //         if($vtype[$k] == 3)
                                //         {
                                //             $vno = $receipt[$k];
                                //         }
                                //         if($vtype[$k] == 4)
                                //         {
                                //             $vno = $receipt[$k];
                                //         }
                                //         if($vtype[$k] == 5)
                                //         {
                                //             $vno = $receipt[$k];
                                //         }
                                //         if($vtype[$k] == 7)
                                //         {
                                //             $vno = $receipt[$k];
                                //         }
                                //         $html.=$vno.'<br>'; 
                                //     } 
                                // }


                                for ($k = 0; $k < sizeof($receipt); $k++) {
                                    if (!empty($receipt[$k])) {
                                        $vno = '';
                                        $prefixes = ["CRV-", "BRV-", "JV-", "AJV-", "DJV-"];
                                        foreach ($prefixes as $prefix) {
                                            if (strpos($receipt[$k], $prefix) === 0) {
                                                $vno = substr($receipt[$k], strlen($prefix));
                                                break;
                                            }
                                        }
                                        $html .= intval(preg_replace('/\D/', '', $vno)) . '<br>';
                                    }
                                }




                                $tc = $tc + $amountpins;
                                $balance = $due_am - $amountpins;

                                $sur_per_sql = "SELECT surcharge_percentage FROM config";
                                $sur_per_res = $conn->query($sur_per_sql)->fetch_assoc();

                                $dpc_posted_date_sql = "SELECT date FROM payment WHERE amount > 0 AND referanceid = '" . $acc1['id'] . "'
                    AND remarks LIKE 'DPC Charges Applied for the month of%' ORDER BY id DESC LIMIT 1";
                                $dpc_posted_date_res = $conn->query($dpc_posted_date_sql)->fetch_assoc();

                                $fine = 0;
                                $tfine = 0;
                                $surcharge_apply_month_year = '01-10-2022';



                                if (empty($dpc_posted_date_res['date'])) {
                                    if (strtotime(date('d-m-Y')) > strtotime($create)) {
                                        if (strtotime(date('d-m-Y', strtotime($create))) > strtotime($surcharge_apply_month_year)) {
                                            $start = strtotime($create);
                                            $end = time();
                                            $interval = abs($end - $start) / 86400;
                                            $days_between = ceil($interval);
                                            if ($days_between > 0 && $balance > 0) {
                                                $fine = (($balance / 100) * $sur_per_res['surcharge_percentage']) * $days_between;
                                            }
                                            $tfine = $tfine + $fine;
                                        }
                                        // ✅ Insert into database if fine exists


                                        // if ($fine > 0) {
                                        //     $sql = "INSERT INTO surcharge (amount, ms_id,created_at)
                                        //             VALUES ('$fine', '".$members['msid']."', NOW())";
                                        //     $conn->query($sql);
                                        // }
                                    }
                                } else if (date('d-m-Y', strtotime($dpc_posted_date_res['date'])) > date('d-m-Y', strtotime($result_members['cdate']))) {
                                    if (strtotime(date('d-m-Y')) > strtotime($create)) {
                                        if (strtotime(date('d-m-Y', strtotime($create))) > strtotime($surcharge_apply_month_year)) {
                                            $start = strtotime($create);
                                            $end = time();
                                            $interval = abs($end - $start) / 86400;
                                            $days_between = ceil($interval);
                                            if ($days_between > 0 && $balance > 0) {
                                                $fine = (($balance / 100) * $sur_per_res['surcharge_percentage']) * $days_between;
                                            }
                                            $tfine = $tfine + $fine;
                                        }
                                    }
                                }




                                // ✅ Fetch any DPC payment
                                $dpc_posted_date_sql2 = "
    SELECT id, date 
    FROM payment 
    WHERE amount > 0 
      AND referanceid = '" . $acc1['id'] . "'
      AND remarks LIKE 'DPC Charges Applied for the month of%' 
    ORDER BY id ASC
";
                                $dpc_posted_date_res2 = $connection->createCommand($dpc_posted_date_sql2)->queryOne();

                                // // ✅ Calculate fine
                                // $currentFine = $dpc_posted_date_res2 ? 0 : $fine;
                                // $fines[] = $currentFine;


                                // $tfine2 = array_sum($fines);



                                // 🔹 Determine fine value
                                if ($dpc_posted_date_res2 && $dpc_posted_date_res2['amount'] > 0) {
                                    // ✅ DPC already posted → don’t display fine
                                    $fine_display = '0';
                                    $fine_value = 0;
                                } else {
                                    // ⚠️ Otherwise show surcharge
                                    $fine_display = number_format($fine);
                                    $fine_value = $fine;
                                }
                                $total_fine += $fine_value;
                                // echo '<pre>';print_r($fine_value);


                                // ✅ Build surcharge section only if fine > 0
                                // $surcharge_row_html = '';
                                // if ($fine_display > 0) {
                                //     $surcharge_row_html = '
                                //         <tr style="font-size: 10px;">
                                //             <td style="border:0px !important;"><b>Surcharge Amount:</b></td>
                                //             <td style="border:0px !important; color:#dc3545;"><b>' . $fine_display. '</b></td>
                                //         </tr>
                                //     ';
                                // }


                                // // ✅ Replace the placeholder with the surcharge row
                                // $html= str_replace('<!--SURCHARGE_PLACEHOLDER-->', $surcharge_row_html, $html);



                                $html .= '</td>
            
            <td align="right">' . number_format($balance) . '</td>
            <td align="right" style="color:red;">' . $fine_display . '</td>
                                    <td align="right">' . $members['lab' . $lab] . '</td>
                                ';
                                if ($insert == 1) {
                                    $create = $create;
                                } else {
                                    $next_due_date = strtotime($create . ' + ' . $tno . ' Months');
                                    $create = date('Y-m-d', $next_due_date);
                                }
                            } while ($insert < $insplan);
                            $totaldue += $td;
                            $totalpaid += $tc;
                            if ($tc == $td) {
                                $style = 'style="background:green; font-size:16px;"';
                            } else {
                                $style = 'style="background:#ff6e6e; font-size:16px;"';
                            }

                            $html .= '<tr >
                                <td colspan="2" align="center" ><b> Total</b></td>
                                <td colspan="" align="right"><b>' . number_format($td) . '</b></td>
                                <td colspan="1" align="right"><b>' . number_format($tc) . '</b></td>
                                <td colspan="2" align="right"></td>
                                <td align="right"><b>' . number_format(($td - $tc)) . '</b></td>
                                <td align="right" style="color:red;"><b>' . number_format(($total_fine)) . '</b></td>
                                <td colspan="1" align="right"></td>
                            </tr>
                            </tbody>
                          </table>';
                            echo $html;

                            $totaldue += $td;
                            $totalpaid += $tc;

                            $html = '';
                            $html .= '<br>
                        <table border="1" width="100%" cellpadding="2">
                            <tr>
                                <td  style="color:Black; text-align:left;"><h3>Other Charges</h3></td>
                            </tr>
                        </table>  
                        <table class="table table-striped table-new table-bordered" style="width:100%;border-collapse: collapse;" cellspacing="" cellpadding="4">
                            <thead >
                                <tr >
                                    <th style="color:Black; "align="center" width="06%"><b>Sr No.</b></th>
                                    <th style="color:Black; "align="center" width="10%"><b>Due Date</b></th>
                                    <th style="color:Black; "align="center" width="13%"><b>Due Amount</b></th>
                                    <th style="color:Black; "align="center" width="14%"><b>Paid Amount</b></th>
                                    <th style="color:Black; "align="center" width="10%"><b>Paid Date</b></th>
                                    <th style="color:Black; "align="center" width="14%"><b>Receipt No</b></th>
                                    <th style="color:Black; "align="center" width="10%"><b>Balance</b></th>
                                    <th style="color:Black; "align="center" width="23%"><b>Narration</b></th>
                                </tr>
                            </thead>';
                            $sql_payment  = "
    SELECT * FROM payment WHERE referanceid='" . $acc1['id'] . "' AND pfor = 2 
    AND remarks IN ('MBV Charges', 'PF Charges', 'Corner Charges', 'NDC Charges', 'Transfer Charges', 'Non-Filer Installment Tax', 'Filer Installment Tax','PF + Corner',
    'PF + MBV','MBV + Corner','PF + Corner + MBV') 
    ORDER BY 
    CASE 
    WHEN remarks IN ('MBV Charges', 'PF Charges', 'Corner Charges','PF + Corner','PF + MBV','MBV + Corner','PF + Corner + MBV') THEN 1
    WHEN remarks IN ('NDC Charges', 'Transfer Charges') THEN 2
    WHEN remarks IN ('Non-Filer Installment Tax', 'Filer Installment Tax') THEN 3
    ELSE 4
    END,
    date




";

                            $result2 = $conn->query($sql_payment);
                            $i = 0;
                            $td = 0;
                            $tc = 0;


                            while ($row2 = $result2->fetch_assoc()) {
                                $current_row_paid_amount = 0;
                                $date = array();
                                $amount = array();
                                $receipt = array();
                                $ptype = array();
                                $sqlpayment  = "SELECT * from payment where sid='" . $row2['id'] . "' and referanceid='" . $acc1['id'] . "' AND amount1 != '' ";
                                $resultp = $conn->query($sqlpayment);
                                if ($resultp->num_rows > 0) {
                                    while ($resp1 = $resultp->fetch_assoc()) {
                                        array_push($date, $resp1['date']);
                                        array_push($amount, $resp1['amount1']);

                                        $sql = "SELECT * FROM transaction where id='" . $resp1['vid'] . "' ";
                                        $ressql = $conn->query($sql);
                                        if ($ressql->num_rows > 0) {
                                            $res = $ressql->fetch_assoc();
                                            if ($res['vtype'] == 4) {
                                                $val = $res['receipt'];
                                                $type = $res['cheque_no'];
                                            } else if ($res['vtype'] == 3) {
                                                $val = $res['receipt'];
                                                $type = 'Cash';
                                            } else if ($res['vtype'] == 5) {
                                                $val = $res['receipt'];
                                                $type = 'Adjustment';
                                            } else if ($res['vtype'] == 7) {
                                                $val = $res['receipt'];
                                                $type = 'JV';
                                            }
                                            array_push($receipt, $val);
                                            array_push($ptype, $type);
                                        }
                                    }
                                }

                                $payment_id = $row2['id'];
                                //   echo '<pre>';print_r($payment_id);
                                $chk_wo_sql = "SELECT * FROM waveoff_dpc WHERE payment_id = '" . $payment_id . "' AND ms_id = '" . $_REQUEST['id'] . "'
                        ORDER BY id DESC";
                                $chk_wo_res = $conn->query($chk_wo_sql)->fetch_assoc();
                                // echo '<pre>';print_r($chk_wo_res);
                                $waved_off_text = '';
                                if (!empty($chk_wo_res)) {
                                    $waved_off_text = '<p style="color: red; font-size: 8px;text-align:center;width:20px;">' . $chk_wo_res['remarks'] . ' ( Amount: ' . $chk_wo_res['amount'] . ' )</p>';
                                }

                                $i = $i + 1;
                                $html .= '<tr>
                <td align="center" style=" border: 1px solid black; font-size: 10px;">' . $i . '</td>
                <td align="right" style=" border: 1px solid black; font-size: 10px;">' . date('d-m-Y', strtotime($row2['date'])) . $waved_off_text . '</td>';
                                $html .= '<td align="right" style=" border: 1px solid black; font-size: 10px;">' . number_format($row2['amount']) . '</td>';
                                $html .= ' <td align="right" style=" border: 1px solid black; font-size: 10px;">';
                                for ($k = 0; $k < sizeof($amount); $k++) {
                                    $html .= number_format($amount[$k]);
                                    if ($k != (sizeof($amount) - 1)) {
                                        $html .= '<br>';
                                    }
                                    $tc += $amount[$k];
                                    $current_row_paid_amount += $amount[$k];
                                }
                                $html .= '</td>';

                                $html .= ' <td align="right" style=" border: 1px solid black; font-size: 10px;">';

                                for ($k = 0; $k < sizeof($date); $k++) {
                                    $html .= date('d-m-Y', strtotime($date[$k]));
                                    if ($k != (sizeof($date) - 1)) {
                                        $html .= '<br>';
                                    }
                                }
                                $html .= '</td>';
                                // $html .= ' <td align="right" style=" border: 1px solid black; font-size: 10px;">';
                                // for ( $k = 0; $k < sizeof($receipt); $k++ ) {
                                //     $html .= $receipt[$k];
                                //     if($k != (sizeof($receipt) - 1)){
                                //         $html.='<br>';
                                //     }
                                // }
                                // $bal = $row2['amount'] - $current_row_paid_amount;
                                // $html .= '</td>';

                                $html .= ' <td align="right" style="border: 1px solid black; font-size: 10px;">';
                                $prefixes = ["CRV-", "BRV-", "JV-", "AJV-", "DJV-", "Jv-", "MJV-", "IJV-"];
                                for ($k = 0; $k < sizeof($receipt); $k++) {
                                    $receiptNumber = $receipt[$k];
                                    foreach ($prefixes as $prefix) {
                                        if (strpos($receiptNumber, $prefix) === 0) {
                                            $receiptNumber = substr($receiptNumber, strlen($prefix));
                                            break;
                                        }
                                    }
                                    $html .= $receiptNumber;
                                    // $html .= intval(preg_replace('/\D/', '', $receiptNumber));
                                    if ($k != (sizeof($receipt) - 1)) {
                                        $html .= '<br>';
                                    }
                                }
                                $bal = $row2['amount'] - $current_row_paid_amount;
                                $html .= '</td>';

                                $html .= '<td align="right" style=" border: 1px solid black; font-size: 10px;">' . $bal . '</td>';
                                for ($k = 0; $k < sizeof($ptype); $k++) {
                                    if ($k != (sizeof($ptype) - 1)) {
                                    }
                                }
                                $html .= '<td align="right" style=" border: 1px solid black; font-size: 10px;">' . $row2['remarks'] . '</td>
            </tr>';
                                $td += $row2['amount'];
                            }

                            if ($tc == $td) {
                                $html .= '
                                <tr >
                                    <td colspan="2"><b>Total</b></td>
                                    <td align="right"><b>' . number_format($td) . '</b></td>
                                    <td align="right"><b>' . number_format($tc) . '</b></td>
                                    <td align="right"colspan="2"></td>
                                    <td align="right" ><b>' . number_format(($td - $tc)) . '</b></td>
                                    <td align="right" ></td>
                                    
                                </tr>';
                            } else {
                                $html .= '
                                <tr >
                                    <td colspan="2"><b>Total</b></td>
                                    <td align="right"><b>' . number_format($td) . '</b></td>
                                    <td align="right"><b>' . number_format($tc) . '</b></td>
                                    <td align="right" colspan="2"></td>
                                    <td align="right" ><b>' . number_format(($td - $tc)) . '</b></td>
                                    <td align="right" ></td>
                                    
                                </tr>';
                            }
                            $html .= '
                        </table>';
                            $totaldue += $td;
                            $totalpaid += $tc;
                            echo $html;
                            ?>
                            <div style="clear:both"></div>
                        </div>
                        <hr style="margin:5px 0px;" />
                    </div>
                    <footer style="text-align: center; font-size: 12px; ">
                        <p style="font-size: 10px;">
                            <b>Note:</b>Under sec <b>236k (3)</b> of income tax ordinance tax is applicable in addition to installments amount.
                            For person appearing on Active Taxpayer (ATL) list <b>1.5%</b>, Person appearing on Active Taxpayer list, but have not filed return by due date, <b>4.5%</b>. Person not appearing on Active Taxpayer list, <b>10.5%</b></b>
                        </p>
                        <br>
                        <!--<p>-->
                        <!--    <b>Address:</b> Citi Housing Kharian, Main GT Road Pabbi, Sarai e Alamgir Kharian-->
                        <!--</p>-->
                        <!--<p>-->
                        <!--    <b>UAN:</b> 053 111 555 551-->
                        <!--    <b>Toll Free: </b> 0800 04444-->
                        <!--</p>-->
                        <!--<p>-->
                        <!--    <b>Email:</b> info@citihousing.pk-->
                        <!--    <b>Web: </b> www.citihousing.pk-->
                        <!--</p> -->
                    </footer>
                </div>

            </div>

        <?php } else {
            $counts++; ?>
            <div id="page-wrap" style="background-color:#FFFFFF;page-break-after: always;">
                <br><br>
                <?php
                // $_REQUEST['id']=$members['msid'];
                if ($members['price'] == '') {
                    $members['price'] = 0;
                }
                ?>

                <div style="min-height: 350px; padding: 10px; page-break-after: always; padding-left: 40px; padding-right: 40px;">
                    <div>
                        <div style="width:16%;float: left; padding-bottom: 5px;">
                            <img src="../img/<?php echo $s['logo']; ?>" style="margin-top: -19px !important;" alt="logo" width="100px;" />
                        </div>
                        <div style="width:50%;float: left;  padding-bottom: 15px;">
                            <p style="font-size: 25px; font-weight:bold;"> <?php echo $s['companyname']; ?> </p>
                            <p style="font-size: 20px;"> <?php echo $s['adrress']; ?> </p>
                            <!--<p style="font-size: 15px;"> <?php //echo $s['email'].', '.$s['phonenumber']; 
                                                                ?>-->
                            <b>
                            </b>
                            </p>
                        </div>
                        <div style="width:30%;float: left;padding-bottom: 15px;"> <span> MS # : </span>
                            <span style="color:#353535;"><?php echo $members['plotno']; ?></span>
                            <hr />
                            <span> Registration # : </span>
                            <span style="color:#353535;"><?php echo $members['app_no']; ?></span>
                            <hr />
                            <span> Dated : </span>
                            <span style="color:#353535;"><?php echo date("d M Y"); ?></span>

                            <hr />
                        </div>
                    </div>
                    </br></br>
                    <div style="clear:both;"></div>
                    <div>
                        <?php

                        /*Spliting Address into multiple Lines*/
                        $address_string = $members['address'];
                        $address_words = explode(" ", $address_string);
                        $address_output = "";

                        for ($i = 0; $i < count($address_words); $i++) {
                            $address_output .= $address_words[$i] . " ";
                            if (($i + 1) % 7 == 0) {
                                $address_output .= "<br>";
                            }
                        }
                        $member_phone = '';
                        if (!empty($members['phone']) && $members['phone'] != '') {
                            $member_phone = $members['phone'];
                        } else {
                            $member_phone = 'N/A';
                        }
                        if ($members['net'] == 0) {
                            $members['net'] = 1;
                        }
                        $htmlmembers = '
                    <div style="width:100%;float: left;font-size: 18px;margin-top: 15px; padding-bottom: 15px;">
                        <table style="width: 100% !important;">
                            
                            <tr>
                                <td style="width: 12%; border: 0px !important;"><b>Reg/File #:</b></td>
                                <td style="width: 88%; border: 0px !important;">' . $members['app_no'] . '</td>
                            </tr>
                              <tr>
                                <td style="width: 12%; border: 0px !important;"><b>Name:</b></td>
                                <td style="width: 30%; border: 0px !important;">' . $members['name'] . '</td>
                               
                            </tr>
                            
                             <tr>
                              <td style="width: 12%; border: 0px !important;"><b>' . $members['Relations'] . ' Name:</b></td>
                                <td style="width: 30%; border: 0px !important;">' . $members['sodowo'] . '</td>
                              </tr>
                                   <tr>
                                <td style="width: 12%; border: 0px !important;"><b>Address:</b></td>
                                <td style="width: 88%; border: 0px !important;">' . $address_output . '</td>
                            </tr>
                              <tr>
                                <td style="width: 12%; border: 0px !important;"><b>Contact No:</b></td>
                                <td style="width: 88%; border: 0px !important;">' . $member_phone . '</td>
                            </tr>
                            
                            <tr>
                                <td style="width: 12%; border: 0px !important;"><b> Plot #:</b></td>
                                <td style="width: 88%; border: 0px !important;">' . $plot . '</td>
                            </tr>
                            <tr>
                                <td style="width: 12%; border: 0px !important;"><b>Block:</b></td>
                                <td style="width: 88%; border: 0px !important;">' . $block . '</td>
                            </tr>
                            <tr>
                                <td style="width: 12%; border: 0px !important;"><b>Category :</b></td>
                                <td style="width: 88%; border: 0px !important;">' . $categories_list . '</td>
                            </tr>
                            <tr>
                                <td style="width: 12%; border: 0px !important;"><b>Size:</b></td>
                                <td style="width: 88%; border: 0px !important;">' . $members['size'] . '</td>
                            </tr>
                           
                        </table>
                    </div>
                    <br>
                    
                    </p><br><br><br><br><br><br>
                    <p></p><p></p><p></p>
                    <p style="font-size: 17px !important; text-align: left;"><b>Note:</b>
                   Please be informed that according to our record, your next installment of plot is due on <b>AUG 15th 2025</b>. Kindly ensure that you submit your installment before due date. Non deposit of timely installment will result in blocking and further cancellation of your file.<br>
<b>Note:</b> For future coordination please provide your Email address and WhatsApp Number.</p><br>
<p style="font-size: 16px !important; text-align: left;"><b>If you have already paid the installments, please ignore this letter.</b></p><br>
                    '; ?>
                        <style>
                            .urdu {
                                font-family: 'Noto Nastaliq Urdu', serif;
                            }
                        </style>

                        <?php
                        $htmlmembers .= '<p  class="urdu" style="font-size: 18px; text-align: right; direction: rtl;">
    <strong>: نوٹ</strong><br>
    آپ کو مطلع کیا جاتا ہے کہ سٹی ہاؤسنگ کے ریکارڈ کے مطابق آپ کے پلاٹ کی اگلی قسط مورخہ 
    <strong>15 اگست 2025</strong> کو واجب الادا ہو گی۔ برائے مہربانی اپنی قسط وقت سے پہلے جمع کروائیں۔
    بروقت قسط جمع نہ کروانے کی صورت میں آپ کا پلاٹ بلاک اور بعد ازاں منسوخ کر دیا جائے گا۔
    کسی بھی قسم کی معلومات کے لیے درج ذیل نمبرز پر رابطہ کریں۔<br><br>
    
    <strong>نوٹ:</strong> برائے مہربانی مستقبل میں رابطے کے لئے اپنی ای-میل اور واٹس ایپ نمبر فراہم کریں۔<br><br>
    
<strong> اگر آپ اپنی قسط جمع کروا چکے ہیں تو اس مراسلہ کو نظرانداز کر دیں۔ شکریہ</strong></p>
                    
                    ';
                        echo $htmlmembers;

                        ?>
                        <br><br>
                        <p style="font-size: 18px;">
                            <b class="urdu">
                                انتظامیہ
                                <br><br>
                                سٹی ہاؤسنگ کھاریاں
                            </b>
                            <br><br>
                            <b>UAN #</b> 053-111-555-551 <br>
                            <b>Title:</b> Citi Housing (Pvt) Ltd. <br>
                            <b>IBAN:</b> PK39 MUCB 0546 0742 0101 4108<br>
                            <b>A/C No.</b> 0546 0742 0101 4108<br>
                            <b>Bank:</b> MCB Branch Code 0653<br>
                            <b>City:</b> Sarai Alamgir<br>
                            <b>WhatsApp:</b> +92 305 9213312/+92 310 4759959<br>
                            <!--<b>Email:</b> gmmarketingkharian@citihousing.pk<br>-->
                        </p>
                        <br><br><br><br><br>

                        <hr style="margin:5px 0px;" />
                    </div>
                    <footer style="text-align: center; font-size: 12px; ">
                        <p style="font-size: 10px;">
                            <b>Note:</b>Under sec <b>236k (3)</b> of income tax ordinance tax is applicable in addition to installments amount.
                            For Active Taxpayer <b> 1.5% </b>Late filers <b> 4.5% </b>and for inactive taxpayer <b> 10.5%</b></b>
                        </p>
                        <br>
                        <p>
                            <b>Address:</b> Citi Housing Kharian, Main GT Road Pabbi, Sarai e Alamgir Kharian
                        </p>
                        <p>
                            <b>UAN:</b> 053 111 555 551
                            <b>Toll Free: </b> 0800 04444
                        </p>
                        <p>
                            <b>Email:</b> info@citihousing.pk
                            <b>Web: </b> www.citihousing.pk
                        </p>
                    </footer>
                </div>
            <?php
        }
            ?>
            </div>
        <?php } ?>


</body>

</html>