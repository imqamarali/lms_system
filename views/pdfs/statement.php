<?php
session_start();


// agar session me kuch bhi set nahi hai
if (empty($_SESSION['user_array']['id'])) {

    echo '<div style="text-align: center; margin-top: 2.5rem;">
    <a href="https://cgrems.com/ch/web/index.php" 
       style="color: white; background: #007BFF; padding: 8px 12px; 
       text-decoration: none; border-radius: 4px; display: inline-block;">
       Please Login
    </a>
</div>';

    // matlab koi login/session nahi
    header("Location:https://cgrems.com/ch/web/index.php");
    exit();
}


/* Designed by Ahmed Shehryar */

require_once('tcpdf_include.php');

include "../../db.php";
if (!isset($_SESSION)) {
    session_start();
}

$member12 = "SELECT *,ip.id as plid, p.id AS pid,accounts.id AS aid,mp.id AS msid,mp.modify_date AS cdate,mp.create_date AS cr_date,
members.name AS member_name, ip.account_id AS ins_accId,p.atype,sec.sector_name as sector_name,p.type as plottype
FROM memberplot mp 
LEFT JOIN members on(members.id=mp.member_id)
LEFT JOIN plots p ON (p.id = mp.plot_id)
LEFT JOIN projects pro ON (pro.id = p.project_id)
LEFT JOIN size_cat sc ON (sc.id = p.size2)
LEFT JOIN installment_plan ip ON (ip.id = mp.insplan)
LEFT JOIN accounts ON (accounts.ref=mp.id and accounts.type=1)
LEFT JOIN relations mem_rel ON (mem_rel.RelationsID = members.title)
LEFT JOIN sectors sec ON (p.sector=sec.id)
WHERE mp.id = '" . $_REQUEST['id'] . "'";
$result12 = $conn->query($member12);
$members = $result12->fetch_assoc();

if (empty($members)) {
    die('Member not found');
}


// print_r($members); exit;
$associate_sql = "SELECT m.name, m.sodowo, m.cnic,mem_rel.Relations AS mem_relation FROM associates ass
JOIN members m ON (m.id = ass.mid)
JOIN relations mem_rel ON (mem_rel.RelationsID = m.title)
WHERE ass.msid = '" . $_REQUEST['id'] . "'";
$associate_cmd = $conn->query($associate_sql);
$associate_res = $associate_cmd->fetch_assoc();


$merge_sql = "SELECT SUM(deduction_amount) AS merge_amount,name as name , cancelplot.type as ctype, cancelplot.approve as approve FROM cancelplot
LEFT JOIN canceltype ON (cancelplot.type=canceltype.id)
left join memberplot on cancelplot.plot_id = memberplot.plot_id
WHERE  cancelplot.approve IN (0,1) AND cancelplot.plot_id = '" . $members['pid'] . "' AND (cancelplot.type=3 OR cancelplot.type=5) AND (memberplot.status = 'Merged' or memberplot.status = 'merged in other project' or memberplot.status = 'Cancel' or memberplot.status = 'Cancel Request') ";
$merge_cmd = $conn->query($merge_sql);
$merge_res = $merge_cmd->fetch_assoc();
// print_r($merge_res); exit;


$allApproved = true; // assume all approved

$merge_sqlnew = "
    SELECT 
        cancelplot.deduction_amount,
        canceltype.name,
        cancelplot.type AS ctype,
        cancelplot.approve
    FROM cancelplot
    LEFT JOIN canceltype ON cancelplot.type = canceltype.id
    LEFT JOIN memberplot ON cancelplot.plot_id = memberplot.plot_id
    WHERE cancelplot.plot_id = '" . $members['pid'] . "'
      AND cancelplot.type IN (3,5)
      AND cancelplot.approve IN (0,1)
      AND memberplot.status IN ('Merged', 'merged in other project', 'Cancel', 'Cancel Request')
";

$merge_cmdnew = $conn->query($merge_sqlnew);

while ($mew = $merge_cmdnew->fetch_assoc()) {
    // check if any approve = 0
    if ($mew['approve'] == 0) {
        $allApproved = false;
        break; // no need to check further
    }
}

$merge_sql2 = "SELECT SUM(deduction_amount) AS merge_amount,name as name , cancelplot.type as ctype FROM cancelplot
LEFT JOIN canceltype ON (cancelplot.type=canceltype.id)
left join memberplot on cancelplot.plot_id = memberplot.plot_id
WHERE  cancelplot.approve=1 AND cancelplot.plot_id = '" . $members['pid'] . "' AND (cancelplot.type=3 OR cancelplot.type=5) AND (memberplot.status = 'Merged' or memberplot.status = 'merged in other project' or memberplot.status = 'Cancel' or memberplot.status = 'Cancel Request') ";
$merge_cmd2 = $conn->query($merge_sql2);
$merge_res2 = $merge_cmd2->fetch_assoc();

$refund_sql = "SELECT SUM(deduction_amount) AS refund_amount , cancelplot.type as ctype FROM cancelplot 
left join memberplot on cancelplot.plot_id = memberplot.plot_id
WHERE cancelplot.plot_id = '" . $members['pid'] . "' AND cancelplot.type=4 AND (memberplot.status = 'Refund' or memberplot.status ='Cancel')";
$refund_cmd = $conn->query($refund_sql);
$refund_res = $refund_cmd->fetch_assoc();

$buyback_sql = "SELECT SUM(deduction_amount) AS buyback_amount, memberplot.status , cancelplot.plot_id , cancelplot.type as ctype FROM cancelplot 
left join memberplot on cancelplot.plot_id = memberplot.plot_id
WHERE cancelplot.plot_id = '" . $members['pid'] . "' AND cancelplot.type = 1 AND (memberplot.status = 'BuyBack' or memberplot.status ='Cancel')";

$buyback_cmd = $conn->query($buyback_sql);
$buyback_res = $buyback_cmd->fetch_assoc();

/*if ($buyback_res['buyback_amount']) {
    $html .= '<p style="color: red; text-align: center; font-size: 15px;"><b>(BuyBack)</b></p>';
}
    */


$cancel_sql = "SELECT 
    SUM(deduction_amount) AS cancel_amount, 
    memberplot.status, 
    cancelplot.plot_id  , cancelplot.type as ctype
FROM cancelplot 
LEFT JOIN memberplot ON cancelplot.plot_id = memberplot.plot_id 
WHERE cancelplot.plot_id = '" . $members['pid'] . "' 
  AND cancelplot.type = 2 
  AND memberplot.status = 'Cancel'";

$cancel_cmd = $conn->query($cancel_sql);
$cancel_res = $cancel_cmd->fetch_assoc();



// echo  $employee_cmd2['name'];


$html = '';

class MYPDF extends TCPDF
{
    public function Header()
    {
        include "../../db.php";

        $bt = " AND mp.app_no BETWEEN '" . $_REQUEST['from'] . "' AND '" . $_REQUEST['to'] . "'";
        $ms = "SELECT * FROM config";
        $m = $conn->query($ms);
        $s = $m->fetch_assoc();
        $image_file = K_PATH_IMAGES . $s['logo'];
        // echo $image_file;exit;


        $header_sql = "SELECT * FROM memberplot mp
        WHERE mp.id = '" . $_REQUEST['id'] . "'";
        $header_cmd = $conn->query($header_sql);
        $header_res = $header_cmd->fetch_assoc();





        // Set font
        $this->SetFont('helvetica', '', 9);

        $html .= '
            <table width="100%">
                <tr>
                    <td width="14%" style="align:left;">
                        <table>
                            <tr>
                                <td><img src="../../img/' . $s['logo'] . '" style="width: 75px; height: 75px;"></td>
                            </tr>
                        </table>
                    </td>
                    <td width="52%" style="align:left;">
                        <table>
                            <tr>
                                <td></td>
                            </tr>
                            <tr>
                                <td><h1>' . $s['companyname'] . '</h1></td>
                            </tr>
                            <tr>
                                <td><h4>' . $s['adrress'] . '</h4></td>
                            </tr>
                        </table>
                    </td>
                    <td>
                        <table>
                            <tr>
                                <td></td>
                            </tr>
                            <tr>
                                <td style="border-bottom:1px solid ligthgray;">MS # : ' . $header_res['plotno'] . '</td>
                            </tr>
                            <tr>
                                <td style="border-bottom:1px solid ligthgray;">Registration # : ' . $header_res['app_no'] . '</td>
                            </tr>
                            <tr>
                                <td style="border-bottom:1px solid ligthgray;">Dated : ' . date('d M Y') . '</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        ';

        $this->writeHTML($html);
        // Page number

    }

    // Page footer
    public function Footer()
    {
        include "../../db.php";
        $emp_sql = "SELECT * FROM employee WHERE id= '" . $_SESSION['user_array']['id'] . "'";
        $result_emp = $conn->query($emp_sql);
        $res_emp = $result_emp->fetch_assoc();
        // print_r($res_emp);

        date_default_timezone_set('Asia/Karachi');

        // Get the current date and time in Karachi timezone
        $currentDateTime = date("d-m-Y h:i:s A");


        // Position at 15 mm from bottom
        $this->SetY(-23);
        // Set font
        $this->SetFont('helvetica', '', 10);

        $html .= '
            <p style="border-top:1px solid #A8A8A8;font-size:10.1px;" align="center"><b>Note:</b>Under sec <b>236k (3)</b> of income tax ordinance tax is applicable in addition to installments amount.
           For person appearing on Active Taxpayer (ATL) list <b>1.5%</b>, Person appearing on Active Taxpayer list, but have not filed return by due date, <b>4.5%</b>. Person not appearing on Active Taxpayer list, <b>10.5%</b>
            </p>
        ';

        // <br><b>Address:</b> Citi Housing Kharian, Main GT Road Pabbi, Sarai Alamgir Kharian<br> <b>Email:</b> info@citihousing.pk<b> UAN:</b> 053 111 555 551 <b>Toll Free:</b>
        //     0800 04444  <b>Web:</b> www.citihousing.pk

        $this->writeHTML($html);



        $html2 .= '
            <p   align="right" style="font-size:12px;">
            Issued By:  ' . $res_emp['name'] . ' Dated:' . $currentDateTime . '
            </p>
        ';


        $this->writeHTML($html2);
        // Page number

    }
}

// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'A4', PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('');
// $pdf->SetTitle('Customer Account Statement - ' . $members['plotno']);
$pdf->SetSubject('');
$pdf->SetKeywords('');

// set default header data
// $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' ', PDF_HEADER_STRING, array(0,64,255), array(0,64,128));
// $pdf->setFooterData(array(0,64,0), array(0,64,128));

// set header and footer fonts
$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__) . '/lang/eng.php')) {
    require_once(dirname(__FILE__) . '/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// set font
$pdf->SetFont('helvetica', '', 9);
$pdf->SetMargins(10, 28, 10);
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(true);

// add a page
$pdf->AddPage();
// echo 123; exit;
$paidArr = [];
$am1  = "SELECT SUM(payment.amount1) AS amount1, payment.referanceid AS ref FROM payment 
WHERE  payment.amount1 != '' AND payment.remarks != 'Discount' AND jvid=1 and referanceid='" . $members['aid'] . "'";
$am1_cmdp = $conn->query($am1);
$am1_cmd = $am1_cmdp->fetch_assoc();


$cat_sql = "SELECT c.title, cp.plot_id FROM cat_plot cp
LEFT JOIN categories c ON (c.id = cp.cat_id)";
$cat_result = $conn->query($cat_sql);
$catArray = [];
while ($cat_res = $cat_result->fetch_assoc()) {
    $catArray[] = [
        'plot_id' => $cat_res['plot_id'],
        'title' => $cat_res['title']
    ];
}

$acc = "SELECT * FROM accounts where ref='" . $_REQUEST['id'] . "' AND type = 1";
$resultacc = $conn->query($acc);
$acc1 = $resultacc->fetch_assoc();

if (empty($acc1) || !isset($acc1['id'])) {
    die('Account not found');
}

$discount_sql = "SELECT SUM(amount) AS total_discount FROM transaction WHERE pt_id = '" . $acc1['id'] . "' AND ttype = 7";
$discount_cmd = $conn->query($discount_sql);
$discount_res = $discount_cmd->fetch_assoc();

$discountAmount = 0;
if (!empty($discount_res['total_discount']) && $discount_res['total_discount'] > 0) {
    $discountAmount = $discount_res['total_discount'];
}

$oc_sql  = "SELECT SUM(amount) AS total_other_charges FROM payment 
WHERE referanceid='" . $acc1['id'] . "' AND pfor = 2 AND remarks != 'Discount' AND party IS NOT NULL";
$oc_cmd = $conn->query($oc_sql);
$oc_res = $oc_cmd->fetch_assoc();

// function findin($paidArr, $ref, $value)
// {
//     $keys = 0;
//     $index = 0;
//     $count = count($paidArr);

//     while ($index < $count && $keys === 0) {
//         $key = $paidArr[$index];
//         if ($key[$ref] === $value) {
//             $keys = $key;
//         }
//         $index++;
//     }

//     return $keys;
// }

$paid = $am1_cmd['amount1'];

function findin1($search, $ref, $value)
{
    $keys = array();
    foreach ($search as $key) {
        if ($key[$ref] == $value) {
            $keys[] = $key;
        }
    }
    return $keys;
}

$plot = 'N/A';
$block = 'N/A';
if (isset($members['plot_detail_address']) && $members['plot_detail_address'] != '' && $members['plottype'] == 'Plot') {
    $plot = $members['plot_detail_address'];
}

if (isset($members['sector_name']) && $members['sector_name'] != 'Later' && $members['sector_name'] != '') {
    $block = $members['sector_name'];
}

$categories = findin1($catArray, 'plot_id', $members['pid']);
// print_r($categories);exit;
$categories_list = 'N/A';
if (!empty($categories)) {
    $catArr = [];
    foreach ($categories as $category) {
        $catArr[] = $category['title'];
    }

    // $categories_list = implode ( ',' , $catArr );

    $categories_list = implode('+', $catArr);
    // $parts = explode(',', $categories_list);
    // $categories_list=$parts[0];
}
// echo $categories_list ;exit;

$total_discount = 0;
$total_extra = 0;
if (!empty($members['discount']) && $members['discount'] != '') {
    $total_discount = $members['discount'];
}
if (!empty($members['extra']) && $members['extra'] != '') {
    $total_extra = $members['extra'];
}

/*Spliting Address into multiple Lines*/
// $address_string = $members['address'];
// $address_output = '';
// $char_count = 0;

// for ($i = 0; $i < strlen($address_string); $i++) {
//     $address_output .= $address_string[$i];
//     $char_count++;

//     if ($char_count == 48) {
//         $address_output .= "<br>";
//         $char_count = 0;
//     }
// }

$address_string = $members['address'];
$address_output = '';
$char_count = 0;

$words = explode(" ", $address_string);

foreach ($words as $word) {
    $word_length = strlen($word);

    if (($char_count + $word_length) > 150) {
        $address_output .= "<br>";
        $char_count = 0;
    }

    $address_output .= $word . " ";
    $char_count += $word_length + 1; // +1 for the space after each word
}

// echo $address_output; exit;

$member_phone = '';
if (!empty($members['phone']) && $members['phone'] != '') {
    $member_phone = $members['phone'];
} else {
    $member_phone = 'N/A';
}

$html .= '
<table width="100%" >
<tr>
<td>
   <table width="100%"  cellpadding="2">
     <tr>
            <th style="border:1px solid black; color:Black; "> <b>Member Details</b></th>
        </tr>
        <tr style="font-size: 10px;">
            <td width="30%">&nbsp;&nbsp;<b>Name:</b></td>
            <td width="50%">' . $members['member_name'] . '</td>
        </tr>
        <tr style="font-size: 10px;">
            <td width="30%">&nbsp;&nbsp;<b>' . $members['Relations'] . ' Name:</b></td>
            <td width="70%">' . $members['sodowo'] . '</td>
        </tr>
        <tr style="font-size: 10px;">
            <td width="30%">&nbsp;&nbsp;<b>CNIC:</b></td>
            <td>' . $members['cnic'] . '</td>
        </tr>
        <tr style="font-size: 10px;">
            <td width="30%">&nbsp;&nbsp;<b>Address:</b></td>
            <td>' . $address_output . '</td>
        </tr>
        <tr style="font-size: 10px;">
            <td>&nbsp;&nbsp;<b>Phone:</b></td>
            <td>' . $member_phone . '</td>
        </tr>
    </table>
    </td>
    <td>
    
    ';

// if ( !empty ( $associate_res ) ) {
//     if ( $associate_cmd->num_rows == 1 ) {
//         $html .= '
//         <table width="100%" style="font-size: 10px; margin-left: auto; margin-right: 0;" border="1px">
//           ';
// if (empty($associate_res)) {

//         $html .= ' 
//          <tr>
//         <th bgcolor="black" style="color:White;"></th>
//         </tr>
//       ';
//     }else{
//         $html .= '
//          <tr>
//         <th bgcolor="black" style="color:White; "><b>Associate Member Details</b></th>
//         </tr><br>
//         ';
//     }
//           $html .= '  <tr>
//                 <td width="30%" style="padding: 10px;"><b>Name:</b></td>
//                 <td width="50%">'. $associate_res['name'] .'</td>
//             </tr>
//             <tr>
//                 <td width="30%" style="padding: 10px;"><b>'. $associate_res['mem_relation'] .' Name:</b></td>
//                 <td width="50%">'. $associate_res['sodowo'] .'</td>
//             </tr>
//             <tr>
//                 <td width="30%" style="padding: 10px;"><b>CNIC:</b></td>
//                 <td width="50%">'. $associate_res['cnic'] .'</td>
//             </tr>

//         </table>';
//     } else if ( $associate_cmd->num_rows > 1 ) {
//         $associate_cmd1 = $conn->query($associate_sql);
//         while ( $associate_res1 = $associate_cmd1 -> fetch_assoc() ) {
//             $html .= '
//             <table width="100%">
//                 <tr>
//                     <td width="20%"><b>Name:</b></td>
//                     <td width="80%">'. $associate_res1['name'] .' ( '. $associate_res1['cnic'] .' )</td>
//                 </tr>
//             </table>
//             ';
//         }
//     }
// }

if (!empty($associate_res)) {
    if ($associate_cmd->num_rows == 1) {
        $html .= '
        <table width="99%" style=" margin-left: 100px;" cellpadding="2">
            ';

        if (empty($associate_res)) {
            $html .= ' 
                <tr style="font-size: 10px;">
                    <th bgcolor="black" style="color:White;"></th>
                </tr>
            ';
        } else {
            $html .= '
                <tr>
                    <th style="border:1px solid black; color:Black; "> <b>Associate Member Details</b></th>
                </tr>
            ';
        }

        $html .= '  
            <tr style="font-size: 10px;">
                <td width="30%" style="padding: 10px;">&nbsp;&nbsp;<b>Name:</b></td>
                <td width="50%">' . $associate_res['name'] . '</td>
            </tr>
            <tr style="font-size: 10px;">
                <td width="30%" style="padding: 10px;">&nbsp;&nbsp;<b>' . $associate_res['mem_relation'] . ' Name:</b></td>
                <td width="50%">' . $associate_res['sodowo'] . '</td>
            </tr>
            <tr style="font-size: 10px;">
                <td width="30%" style="padding: 10px;">&nbsp;&nbsp;<b>CNIC:</b></td>
                <td width="50%">' . $associate_res['cnic'] . '</td>
            </tr>

        </table>';
    } else if ($associate_cmd->num_rows > 1) {

        $associate_cmd1 = $conn->query($associate_sql);

        $firstIteration = true; // Initialize a flag to check if it's the first iteration

        while ($associate_res1 = $associate_cmd1->fetch_assoc()) {
            if ($firstIteration) {
                $html .= '
        <table width="100%" cellpadding="2">
        <tr>
            <th width="100%" style="border-bottom:1px solid black; border-top:1px solid black; border-left:1px solid black; border-right:1px solid black; color:Black;">
                <b>Associate Member Details</b>
            </th>
        </tr>
        ';
                $firstIteration = false; // Set the flag to false after the first iteration
            }

            $html .= '
    <tr style="font-size: 10px;">
        <td width="20%">&nbsp;&nbsp;&nbsp;<b>Name:</b></td>
        <td width="80%">' . $associate_res1['name'] . ' </td>
    </tr>
    <tr style="font-size: 10px;">
        <td width="20%">&nbsp;&nbsp;&nbsp;<b>CNIC:</b></td>
        <td width="80%">' . $associate_res1['cnic'] . '</td>
    </tr>
    ';
        }

        // Close the table only if it was opened
        if (!$firstIteration) {
            $html .= '</table>';
        }
    }
}

$paid_amount = 0;
$paid_percentage = 0;
$remaining_amount = 0;
$ammm = '';
$remarksssss = '';
if (strpos($members['atype'], "Gratis 100%") !== false) {
    $paid_amount = 0;
    $paid_percentage = 0;
    $remaining_amount = $members['net'];
    $total_discount = 0;
    $ammm = '1';
    $remarksssss = $members['atype'];
} else {
    $paid_amount = $paid;

    $net_amount_chk = 1;
    if ($members['net'] > 0) {
        $net_amount_chk = $members['net'];
    }

    $paid_percentage = (($paid / $net_amount_chk) * 100);
    $remaining_amount = $members['net'] - $paid;
}

if (strpos($members['atype'], "Gratis") !== false) {
    $remarksssss = $members['atype'];

    // print_r($paid_amount); exit;
}
if ($members['atype'] == 'Against Land') {
    $remarksssss = $members['atype'];
}
$html .= ' </td>
    </tr>
    </table>';

$html .= '
            <table width="100%" >
            <tr>
            <td>
               <table width="100%"  cellpadding="2">
                 <tr>
                        <th style="border:1px solid black; color:Black; "> <b>File Details</b></th>
                    </tr>
                    <tr style="font-size: 10px;">
                        <td width="30%"><b>&nbsp;&nbsp;Size:</b></td>
                        <td width="60%">' . $members['size'] . '</td>
                    </tr>
                    <tr style="font-size: 10px;">
                        <td width="30%">&nbsp;&nbsp;<b>Plot #:</b></td>
                        <td width="60%">' . $plot . '</td>
                    </tr>
                    <tr style="font-size: 10px;">
                        <td width="30%">&nbsp;&nbsp;<b>Block:</b></td>
                        <td width="60%">' . $block . '</td>
                    </tr style="font-size: 10px;">
                    
                    <tr style="font-size: 10px;">
                        <td width="30%">&nbsp;&nbsp;<b>Category:</b></td>
                        <td width="60%">' . $categories_list . '</td>
                    </tr>
                    <tr style="font-size: 10px;">
                        <td width="30%">&nbsp;&nbsp;<b>Type:</b></td>
                        <td width="60%">' . $members['atype'] . '</td>
                    </tr>
                
                
            </table>
            </td>
            <td>
                <table width="90%"  cellpadding="2">
                <tr>
                    <th width="55%" style="border-bottom:1px solid black;border-top:1px solid black; border-left:1px solid black;color:Black; "><b>Financial Details</b></th>
                    <th width="55%" style="border-bottom:1px solid black;border-top:1px solid black; border-right:1px solid black;color:Black; "></th>
                    </tr>
                <tr style="font-size: 10px;">
                    <td>&nbsp;&nbsp;<b>File Amount:</b></td>
                    <td>' . number_format($members['up']) . '</td>
                </tr>
                
                 <tr style="font-size: 10px;">
                    <td>&nbsp;&nbsp;<b>Paid Amount:</b></td>
                    <td>' . number_format($paid_amount) . ' (' . number_format($paid_percentage, 0) . '%)</td>
                </tr>
                
                <tr style="font-size: 10px;">
                    <td>&nbsp;&nbsp;<b>Remaining Amount:</b></td>
                    <td>' . number_format($remaining_amount) . '</td>
                </tr>
                
                <tr style="font-size: 10px;">
                    <td>&nbsp;&nbsp;<b>Discount <small>(on remaining amount)</small>:</b></td>
                    <td>' . number_format($discountAmount) . '</td>
                </tr>
                
                <tr style="font-size: 10px;">
                    <td>&nbsp;&nbsp;<b>Other Charges:</b></td>
                    <td>' . number_format(!empty($oc_res) && isset($oc_res['total_other_charges']) ? $oc_res['total_other_charges'] : 0) . '</td>
                </tr>
                
                <tr style="font-size: 10px; display: none;" >
                    <td>&nbsp;&nbsp;<b>Net Price:</b></td>
                    <td>' . number_format($members['net']) . '</td>
                </tr>
                
               
                
                ';
if (!empty($merge_res2) && isset($merge_res2['merge_amount']) && $merge_res2['merge_amount'] > 0) {
    $html .= '
                    <tr style="font-size: 10px;">
                        <td>&nbsp;&nbsp;<b>Merged Amount:</b></td>
                        <td>' . number_format($merge_res2['merge_amount']) . '</td>
                    </tr>
                    ';
}
if (!empty($refund_res) && isset($refund_res['refund_amount']) && $refund_res['refund_amount'] > 0) {
    $html .= '
                    <tr style="font-size: 10px;">
                        <td>&nbsp;&nbsp;<b>Refund Amount:</b></td>
                        <td>' . number_format($refund_res['refund_amount']) . '</td>
                    </tr>
                    ';
}

$html .= '
               
            </table>
            </td>
        </tr>
    </table>';
if (!empty($merge_res) && isset($merge_res['merge_amount']) && $merge_res['merge_amount'] > 0 && isset($merge_res['ctype']) && $merge_res['ctype'] == 3) {
    if ($merge_res['merge_amount'] == $paid_amount  && $allApproved) {
        $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(Merged)</b></p>';
    } else {
        $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(MERGE IN PROCESS)</b></p>';
    }
} else if (!empty($merge_res) && isset($merge_res['merge_amount']) && $merge_res['merge_amount'] > 0 && isset($merge_res['ctype']) && $merge_res['ctype'] == 5) {
    if ($merge_res['merge_amount'] == $paid_amount && isset($merge_res['approve']) && $merge_res['approve'] == 1) {
        $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(Merged In Other Project)</b></p>';
    } else {
        $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(MERGE Other Project IN PROCESS)</b></p>';
    }
} else {
    $html .= '';
}
/*echo "rab".$paid_amount ; 
    echo "helo1".$refund_res['refund_amount']  ; exit;*/

/* if ($refund_res['refund_amount'] > 0) {
    if ($refund_res['refund_amount'] == $paid_amount) {
        $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(REFUNDED)</b></p>';
    } else {
        $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(REFUND IN PROCESS)</b></p>';
    }
    } else {
        $html .= '';
    }*/
if (!empty($refund_res) && isset($refund_res['refund_amount']) && $refund_res['refund_amount'] !== null && isset($refund_res['ctype']) && $refund_res['ctype'] == 4) {
    $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(REFUND)</b></p>';
}

if (!empty($buyback_res) && isset($buyback_res['buyback_amount']) && $buyback_res['buyback_amount'] !== null && isset($buyback_res['ctype']) && $buyback_res['ctype'] == 1) {
    $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(BuyBack)</b></p>';
}

if (!empty($cancel_res) && isset($cancel_res['cancel_amount']) && $cancel_res['cancel_amount'] !== null && isset($cancel_res['ctype']) && $cancel_res['ctype'] == 2) {
    $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(Cancelled)</b></p>';
}

// Check if status_com is equal to 1
if (isset($members['status_com']) && $members['status_com'] == 1) {
    $html .= '<p style="color: red; text-align: center; font-size: 18px;"><b>(NON-TRANSFERABLE)</b></p>';
}

$html .= '
    <table border="1" width="100%" cellpadding="3" style="page-break-inside: avoid;">
        <tr>
            <th colspan="8" style="color:black; border:1px solid black;"> <b>Installment Details</b></th>
        </tr>
        <thead>
        <tr bgcolor="solid dark gray">
            <th style="color:White; "align="center" width="06%"><b>Sr No.</b></th>
            <th style="color:White; "align="center" width="12%"><b>Due Date</b></th>
            <th style="color:White; "align="center" width="14%"><b>Due Amount</b></th>
            <th style="color:White; "align="center" width="14%"><b>Paid Amount</b></th>
            <th style="color:White; "align="center" width="10%"><b>Paid Date</b></th>
            <th style="color:White; "align="center" width="15%"><b>Receipt No</b></th>
            <th style="color:White; "align="center" width="10%"><b>Balance</b></th>
            <th style="color:White; "align="center" width="19%"><b>Narration</b></th>
        </tr>
        <thead>';
// <tr bgcolor="solid dark gray">
//     <th style="color:White; "align="center" width="05%"><b>Sr No.</b></th>
//     <th style="color:White; "align="center" width="11%"><b>Due Date</b></th>
//     <th style="color:White; "align="center" width="13%"><b>Due Amount</b></th>
//     <th style="color:White; "align="center" width="9%"><b>Paid Amount</b></th>
//     <th style="color:White; "align="center" width="11%"><b>Paid Date</b></th>
//     <th style="color:White; "align="center" width="14%"><b>Receipt No</b></th>
//     <th style="color:White; "align="center" width="12%"><b>Balance</b></th>
//     <th style="color:White; "align="center" width="10%"><b>Surcharge</b></th>
//     <th style="color:White; "align="center" width="15%"><b>Narration</b></th>
// </tr>

$sur_per_sql = "SELECT surcharge_percentage FROM config";
$sur_per_cmd = $conn->query($sur_per_sql);
$sur_per_res = $sur_per_cmd->fetch_assoc();

$dpc_posted_date_sql = "SELECT date FROM payment WHERE amount > 0 AND referanceid = '" . $acc1['id'] . "'
        AND remarks LIKE 'DPC Charges Applied for the month of%' ORDER BY id DESC LIMIT 1";
$dpc_posted_date_cmd = $conn->query($dpc_posted_date_sql);
$dpc_posted_date_res = $dpc_posted_date_cmd->fetch_assoc();

$paidam = $paid;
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
$rem = $members['net'];
$td = 0;
$tc = 0;
$tfine = 0;
$i = 0;
// echo '<pre>';
do {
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

    if ($members['plid'] > 0) {
    } else {
        if ($members['atype'] !== 'Gratis 100%') {

            $due_am = $members['net'];
            $due_am1 = $members['net'];
        }
    }
    $i++;
    $reciept = '';
    $am = 0;

    // $sqlpayment_1  = "SELECT payment.id AS tid,receipt,amount1,payment.date,vtype FROM payment
    // JOIN transaction ON (transaction.id=payment.vid)
    // WHERE amount1>0  AND referanceid='" . $acc1['id'] . "'  AND jvid>0 $where ORDER BY transaction.id ASC";
    $sqlpayment_1  = "SELECT payment.id AS tid,receipt,amount1,payment.date,vtype FROM payment
            JOIN transaction ON (transaction.id=payment.vid)
            WHERE amount1>0  AND referanceid='" . $acc1['id'] . "'  AND jvid>0 $where ORDER BY CASE WHEN receipt LIKE 'ajv%' THEN 0 ELSE 1 END, transaction.create_date ASC";
    $sqlpayment_1_cmd = $conn->query($sqlpayment_1);
    $sql_count  = "
        SELECT COUNT(*) FROM payment WHERE referanceid='" . $acc1['id'] . "' AND pfor = 2 
            AND remarks IN ('MBV Charges', 'PF Charges', 'Corner Charges', 'NDC Charges', 'Transfer Charges', 'Non-Filer Installment Tax', 'Filer Installment Tax','PF + Corner') 
            ORDER BY  CASE  WHEN remarks IN ('MBV Charges', 'PF Charges', 'Corner Charges','PF + Corner') THEN 1
            WHEN remarks IN ('NDC Charges', 'Transfer Charges') THEN 2
            WHEN remarks IN ('Non-Filer Installment Tax', 'Filer Installment Tax') THEN 3
            ELSE 4
            END,
            date ";

    $resultcount = $conn->query($sql_count);
    $countarray = $resultcount->fetch_assoc();


    $index = 0;
    while ($row = $sqlpayment_1_cmd->fetch_assoc()) {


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
        $index++;
    }
    $thii = 0;
    if ($paidam > 0) {
        if ($due_am <= $paidam) {
            $thii = $due_am;
        } else {
            $thii = $paidam;
        }
    }
    $paidam = $paidam - $due_am;

    // $tc += $thii;

    $balance = $due_am;

    $td += $due_am;

    if ($insert == 1) {
        $create = $members['cr_date'];
    } else if ($insert == 2) {
        $create = date('Y-m-d', strtotime($members['cdate']));
    }

    $html .= '
            <tr>
                <td style="font-size: 10px;">' . $i . '</td>
                <td align="right" style="font-size: 10px;">' . date('d-m-Y', strtotime($create)) . '</td>
                <td align="right" style="font-size: 10px;">' . number_format($due_am) . '</td>
                <td align="right" style="font-size: 10px;">' . $ammm;
    for ($k = 0; $k < sizeof($amount); $k++) {
        if (!empty($amount[$k])) {
            $html .= number_format($amount[$k]);
            if (isset($amount[$k + 1])) {
                $html .= '<br>';
            }
            $balance = $balance - $amount[$k];
            $tc += $amount[$k];
        }
    }
    $html .= '</td>
                <td colspan="1" align="right" style="font-size: 10px;">';
    for ($k = 0; $k < sizeof($date); $k++) {
        if (!empty($date[$k])) {
            $html .= date('d-m-Y', strtotime($date[$k]));
            if (isset($date[$k + 1])) {
                $html .= '<br>';
            }
        }
    }

    $html .= '</td>
                <td colspan="1" align="right" style="font-size: 10px;">';
    for ($k = 0; $k < sizeof($receipt); $k++) {
        if (!empty($receipt[$k])) {
            $vno = '';

            if ($vtype[$k] == 3) {
                $vno = $receipt[$k];
            }
            if ($vtype[$k] == 4) {
                $vno = $receipt[$k];
            }
            if ($vtype[$k] == 5) {
                $vno = $receipt[$k];
            }
            if ($vtype[$k] == 7) {
                $vno = $receipt[$k];
            }
            //This function is added to remove First pre-fix from Receipt No By WASEEM KHAN
            $rec_no = $vno;
            $dash_position = strpos($rec_no, "-");

            if ($dash_position !== false) {
                $rec_no = substr($rec_no, $dash_position + 1);
            }

            $html .= $rec_no;
            if (isset($receipt[$k + 1])) {
                $html .= '<br>';
            }
        }
    }





    $fine = 0;
    $surcharge_apply_month_year = '01-10-2022';
    $surcharge_percentage = isset($sur_per_res['surcharge_percentage']) ? $sur_per_res['surcharge_percentage'] : 0;

    if (empty($dpc_posted_date_res) || empty($dpc_posted_date_res['date'])) {
        if (strtotime(date('d-m-Y')) > strtotime($create)) {
            if (strtotime(date('d-m-Y', strtotime($create))) > strtotime($surcharge_apply_month_year)) {
                $start = strtotime($create);
                $end = time();
                $interval = abs($end - $start) / 86400;
                $days_between = ceil($interval);
                if ($days_between > 0 && $balance > 0 && $surcharge_percentage > 0) {
                    $fine = (($balance / 100) * $surcharge_percentage) * $days_between;
                }
                $tfine = $tfine + $fine;
            }
        }
    } else if (!empty($dpc_posted_date_res['date']) && date('d-m-Y', strtotime($dpc_posted_date_res['date'])) > date('d-m-Y', strtotime($members['cdate']))) {
        if (strtotime(date('d-m-Y')) > strtotime($create)) {
            if (strtotime(date('d-m-Y', strtotime($create))) > strtotime($surcharge_apply_month_year)) {
                $start = strtotime($create);
                $end = time();
                $interval = abs($end - $start) / 86400;
                $days_between = ceil($interval);
                if ($days_between > 0 && $balance > 0 && $surcharge_percentage > 0) {
                    $fine = (($balance / 100) * $surcharge_percentage) * $days_between;
                }
                $tfine = $tfine + $fine;
            }
        }
    }


    // <td align="right" style="color: red;">' . number_format($fine) . '</td>
    $lab_text = isset($members['lab' . $lab]) ? $members['lab' . $lab] : '';
    $html .= '</td>
                <td align="right" style="font-size: 10px;">' . number_format($balance) . '</td>
                <td align="right" style="font-size: 10px;">' . $remarksssss . $lab_text . '</td>
            </tr>
            ';
    if ($insert != 1) {
        $next_due_date = strtotime($create . ' + ' . $tno . ' Months');
        $create = date('Y-m-d', $next_due_date);
    }
} while ($insert < $insplan);


// <td align="right"><b>'. number_format( $tfine ) .'</b></td>
$html .= '
        <tr >
            <td colspan="2"><b>Total</b></td>
            <td align="right"><b>' . number_format($td) . '</b></td>
            <td align="right"><b>' . number_format($tc) . '</b></td>
            <td colspan="2"></td>
            <td align="right"><b>' . number_format(($td - $tc)) . '</b></td>
            <td align="right"></td>
        </tr></table>';
$html .=  '<p></p>';
//   print_r($html); exit;
$total = $i + $countarray['COUNT(*)'];
if ($total > 20) {


    $html .=  '
   <div style="page-break-after: always;"></div>';
}

$html .= '
    <table border="1px" width="100%" cellpadding="2">
        <tr>
            <th  style="color:black; "> <b>Other Charges</b></th>
        </tr>
    </table>
    
    <table border="1" width="100%" cellpadding="3">
        <thead>
        <tr bgcolor="solid dark gray">
            <th style="color:White; "align="center" width="4%"><b>Sr No.</b></th>
            <th style="color:White; "align="center" width="17%"><b>Due Date</b></th>
            <th style="color:White; "align="center" width="11%"><b>Due Amount</b></th>
            <th style="color:White; "align="center" width="14%"><b>Paid Amount</b></th>
            <th style="color:White; "align="center" width="10%"><b>Paid Date</b></th>
            <th style="color:White; "align="center" width="15%"><b>Receipt No</b></th>
            <th style="color:White; "align="center" width="10%"><b>Balance</b></th>
            <th style="color:White; "align="center" width="19%"><b>Narration</b></th>
        </tr>
        <thead>';


$sql_payment  = "
    SELECT * FROM payment WHERE referanceid='" . $acc1['id'] . "' AND pfor = 2 
    and party >0




";
//       $sql_payment  = "
//     SELECT * FROM payment WHERE referanceid='".$acc1['id']."' AND pfor = 2 
//     AND remarks IN ('MBV Charges', 'PF Charges', 'Corner Charges', 'NDC Charges', 'Transfer Charges', 'Non-Filer Installment Tax', 'Filer Installment Tax','PF + Corner',
//     'PF + MBV','MBV + Corner','PF + Corner + MBV') 
//     ORDER BY 
//     CASE 
//     WHEN remarks IN ('MBV Charges', 'PF Charges', 'Corner Charges','PF + Corner','PF + MBV','MBV + Corner','PF + Corner + MBV') THEN 1
//     WHEN remarks IN ('NDC Charges', 'Transfer Charges') THEN 2
//     WHEN remarks IN ('Non-Filer Installment Tax', 'Filer Installment Tax') THEN 3
//     ELSE 4
//     END,
//     date




// ";   
$result2 = $conn->query($sql_payment);
$i = 0;
$td = 0;
$tc = 0;


while ($row2 = $result2->fetch_assoc()) {

    $payment_id = $row2['id'];
    //   echo '<pre>';print_r($payment_id);
    $chk_wo_sql = "SELECT * FROM waveoff_dpc WHERE payment_id = '" . $payment_id . "' AND ms_id = '" . $_REQUEST['id'] . "'
                        ORDER BY id DESC";
    $chk_wo_res = $conn->query($chk_wo_sql)->fetch_assoc();
    // echo '<pre>';print_r($chk_wo_res);
    $waved_off_text = '';
    if (!empty($chk_wo_res)) {
        $waved_off_text = '<p style="color: red; font-size: 8px;width:20px;">' . $chk_wo_res['remarks'] . ' ( Amount: ' . $chk_wo_res['amount'] . ' )</p>';
    }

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

    //  NEW CODE START
    // Check if Due Amount is 0 AND Total Paid Amount is 0
    // If true, skip the rest of the loop so the row is hidden
    if ($row2['amount'] == 0 && $current_row_paid_amount == 0) {
        continue;
    }
    //  NEW CODE END



    $i = $i + 1;
    $html .= '
            <tr>
                <td style=" border: 1px solid #696666c4; font-size: 10px;">' . $i . '</td>
                <td align="right" style=" border: 1px solid #696666c4; font-size: 10px;">' . date('d-m-Y', strtotime($row2['date'])) . $waved_off_text . '</td>';
    $html .= '<td align="right" style=" border: 1px solid #696666c4; font-size: 10px;">' . number_format($row2['amount']) . '</td>';
    $html .= ' <td align="right" style=" border: 1px solid #696666c4; font-size: 10px;">';
    for ($k = 0; $k < sizeof($amount); $k++) {
        $html .= number_format($amount[$k]);
        if ($k != (sizeof($amount) - 1)) {
            $html .= '<br>';
        }
        $tc += $amount[$k];
        $current_row_paid_amount += $amount[$k];
    }
    $html .= '</td>';

    $html .= ' <td align="right" style=" border: 1px solid #696666c4; font-size: 10px;">';

    for ($k = 0; $k < sizeof($date); $k++) {
        $html .= date('d-m-Y', strtotime($date[$k]));
        if ($k != (sizeof($date) - 1)) {
            $html .= '<br>';
        }
    }
    $html .= '</td>';
    $html .= ' <td align="right" style=" border: 1px solid #696666c4; font-size: 10px;">';
    for ($k = 0; $k < sizeof($receipt); $k++) {

        //This function is added to remove First pre-fix from Receipt No By WASEEM KHAN
        $rec_no =  $receipt[$k];
        $dash_position = strpos($rec_no, "-");
        if ($dash_position !== false) {
            $rec_no = substr($rec_no, $dash_position + 1);
        }

        $html .= $rec_no;
        if ($k != (sizeof($receipt) - 1)) {
            $html .= '<br>';
        }
    }
    $bal = $row2['amount'] - $current_row_paid_amount;
    $html .= '</td>';
    $html .= '<td align="right" style=" border: 1px solid #696666c4; font-size: 10px;">' . number_format($bal) . '</td>';
    for ($k = 0; $k < sizeof($ptype); $k++) {
        if ($k != (sizeof($ptype) - 1)) {
        }
    }
    $html .= '<td  align="right" style=" border: 1px solid #696666c4; font-size: 10px;" colspan="2">' . $row2['remarks'] . '</td>
            </tr>';
    $td += $row2['amount'];
}

$html .= '
        <tr >
            <td colspan="2"><b>Total</b></td>
            <td align="right"><b>' . number_format($td) . '</b></td>
            <td align="right"><b>' . number_format($tc) . '</b></td>
            <td align="right"colspan="2"></td>
            <td align="right" ><b>' . number_format(($td - $tc)) . '</b></td>
            <td align="right" ></td>
            
        </tr>
    </table>';


$pdf->writeHTML($html, false, false, true, false, '');
$pdf->lastPage();
// close and output PDF document
$pdf->Output($members['plotno'] . '.pdf', 'I');
/* Designed by Ahmed Shehryar */