[file name]: pppsecrets.php
<?php
/*
 *  Copyright (C) 2018 Laksamadi Guko.
 *
 *  This program is free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 2 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

// hide all error
error_reporting(0);
session_start();

// مسار ملف السحوبات
$withdrawalsFile = 'withdrawals.dat';

// معالجة عمليات السحب والحذف
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // معالجة سحب جديد
    if (isset($_POST['withdrawAmount']) && isset($_POST['withdrawType'])) {
        $withdrawAmount = intval($_POST['withdrawAmount']);
        $withdrawType = $_POST['withdrawType'];
        
        // قراءة السحوبات الحالية
        $withdrawals = [];
        if (file_exists($withdrawalsFile)) {
            $withdrawals = json_decode(file_get_contents($withdrawalsFile), true);
        }
        
        // إضافة السحب الجديد
        $withdrawals[] = [
            'id' => uniqid(),
            'amount' => $withdrawAmount,
            'type' => $withdrawType,
            'date' => date('Y-m-d H:i:s')
        ];
        
        // حفظ السحوبات
        file_put_contents($withdrawalsFile, json_encode($withdrawals));
        
        // إعادة التوجيه لتجنب إعادة الإرسال
        header("Location: ".$_SERVER['REQUEST_URI']);
        exit;
    }
    
    // معالجة حذف سحب
    if (isset($_POST['deleteWithdrawal'])) {
        $deleteId = $_POST['deleteWithdrawal'];
        
        // قراءة السحوبات الحالية
        $withdrawals = [];
        if (file_exists($withdrawalsFile)) {
            $withdrawals = json_decode(file_get_contents($withdrawalsFile), true);
        }
        
        // حذف السحب المحدد
        $withdrawals = array_filter($withdrawals, function($w) use ($deleteId) {
            return $w['id'] !== $deleteId;
        });
        
        // حفظ السحوبات
        file_put_contents($withdrawalsFile, json_encode($withdrawals));
        
        // إعادة التوجيه
        header("Location: ".$_SERVER['REQUEST_URI']);
        exit;
    }
    
    // معالجة حذف جميع السحوبات
    if (isset($_POST['clearAllWithdrawals'])) {
        // حذف ملف السحوبات
        if (file_exists($withdrawalsFile)) {
            unlink($withdrawalsFile);
        }
        
        // إعادة التوجيه
        header("Location: ".$_SERVER['REQUEST_URI']);
        exit;
    }
}

if (!isset($_SESSION["mikhmon"])) {
    echo '
<html>
<head><title>403 Forbidden</title></head>
<body bgcolor="white">
<center><h1>403 Forbidden</h1></center>
<hr><center>nginx/1.14.0</center>
</body>
</html>
';
} else {

    if ($prof == "all") {
        $getsecret = $API->comm("/ppp/secret/print");
        $TotalReg = count($getsecret);

        $countsecret = $API->comm("/ppp/secret/print", array(
            "count-only" => ""
        ));
    } elseif ($prof == "") {
        $getsecret = $API->comm("/ppp/secret/print");
        $TotalReg = count($getsecret);

        $countsecret = $API->comm("/ppp/secret/print", array(
            "count-only" => ""
        ));
    } elseif ($prof != "all") {
        $getsecret = $API->comm("/ppp/secret/print", array(
            "?profile" => "$prof",
        ));
        $TotalReg = count($getsecret);

        $countsecret = $API->comm("/ppp/secret/print", array(
            "count-only" => "",
            "?profile" => "$prof",
        ));
    }
    if ($comm != "") {
        $getsecret = $API->comm("/ppp/secret/print", array(
            "?comment" => "$comm",
        ));
        $TotalReg = count($getsecret);

        $countsecret = $API->comm("/ppp/secret/print", array(
            "count-only" => "",
            "?comment" => "$comm",
        ));
    }
    $getprofile = $API->comm("/ppp/profile/print");
    $TotalReg2 = count($getprofile);

    // حساب إجمالي المدفوعات والدين
    $totalPaid = 0;
    $totalDebt = 0;
    foreach ($getsecret as $secret) {
        if (isset($secret['comment'])) {
            $comment = $secret['comment'];
            if (preg_match('/Payment:(\w+);Amount:(\d+);/', $comment, $matches)) {
                $status = $matches[1];
                $amount = (int)$matches[2];
                if ($status == 'paid') {
                    $totalPaid += $amount;
                } else {
                    $totalDebt += $amount;
                }
            }
        }
    }
    
    // حساب إجمالي السحوبات
    $totalWithdrawn = 0;
    $withdrawals = [];
    if (file_exists($withdrawalsFile)) {
        $withdrawals = json_decode(file_get_contents($withdrawalsFile), true);
        if (is_array($withdrawals)) {
            foreach ($withdrawals as $withdrawal) {
                $totalWithdrawn += $withdrawal['amount'];
            }
        }
    }
    
    // طرح السحوبات من إجمالي المدفوعات
    $netPaid = $totalPaid - $totalWithdrawn;
}
?>
<style>
    .nile-blue-theme {
        --primary-bg: #1e3c72;
        --secondary-bg: #2a5298;
        --accent-color: #f9d423;
        --light-bg: #e6f2ff;
        --table-header-bg: linear-gradient(to bottom, #1e3c72, #2a5298);
        --table-row-alt: #f0f8ff;
        --success-color: #4CAF50;
        --danger-color: #F44336;
        --warning-color: #FF9800;
        --info-color: #2196F3;
    }
    .card-header {
        background: var(--table-header-bg);
        color: white;
        border-bottom: 2px solid var(--accent-color);
    }
    .card {
        border: 1px solid var(--secondary-bg);
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(30, 60, 114, 0.2);
        margin-bottom: 20px;
    }
    .badge.bg-success {
        background: linear-gradient(to right, var(--success-color), #2E7D32) !important;
        border-radius: 20px;
        padding: 8px 15px;
    }
    .badge.bg-danger {
        background: linear-gradient(to right, var(--danger-color), #C62828) !important;
        border-radius: 20px;
        padding: 8px 15px;
    }
    .badge.bg-info {
        background: linear-gradient(to right, var(--info-color), #0b7dda) !important;
        border-radius: 20px;
        padding: 8px 15px;
        cursor: pointer;
    }
    .badge.bg-warning {
        background: linear-gradient(to right, var(--warning-color), #e68a00) !important;
        border-radius: 20px;
        padding: 8px 15px;
    }
    .fa-pie-chart:before {
        color: var(--accent-color);
    }
    table {
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 8px;
        overflow: hidden;
    }
    thead th {
        background: var(--table-header-bg);
        color: white !important;
        text-align: center;
        font-weight: 600;
        padding: 12px 10px;
    }
    tbody tr:nth-child(even) {
        background-color: var(--table-row-alt);
    }
    tbody tr:hover {
        background-color: #d4e4f7 !important;
    }
    .card-footer {
        background: linear-gradient(to right, #1e3c72, #2a5298);
        color: white;
        text-align: center;
        padding: 15px;
        font-weight: bold;
        border-top: 2px solid var(--accent-color);
        border-radius: 0 0 10px 10px;
    }
    .btn-add {
        background: linear-gradient(to right, #1e3c72, #2a5298);
        color: white !important;
        padding: 5px 15px;
        border-radius: 20px;
        border: 1px solid var(--accent-color);
        transition: all 0.3s;
    }
    .btn-add:hover {
        background: linear-gradient(to right, #2a5298, #3a62a8);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    
    /* أنماط إضافية للقائمة المنسدلة */
    .withdraw-dropdown {
        position: absolute;
        background: white;
        border: 1px solid #2a5298;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 4px 12px rgba(30, 60, 114, 0.3);
        z-index: 1000;
        width: 250px;
        right: 0;
        margin-top: 5px;
    }
    .withdraw-dropdown label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #1e3c72;
    }
    .withdraw-dropdown input, .withdraw-dropdown select {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #2a5298;
        border-radius: 20px;
    }
    .withdraw-dropdown button {
        background: linear-gradient(to right, #1e3c72, #2a5298);
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 20px;
        cursor: pointer;
        width: 100%;
        font-weight: bold;
    }
    .withdraw-dropdown button:hover {
        background: linear-gradient(to right, #2a5298, #3a62a8);
    }
    .withdraw-container {
        position: relative;
        display: inline-block;
    }
    
    /* تاريخ السحوبات */
    .withdrawal-history {
        margin-top: 20px;
        padding: 15px;
        border: 1px solid #2a5298;
        border-radius: 10px;
        background-color: var(--light-bg);
        max-height: 200px;
        overflow-y: auto;
    }
    .withdrawal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .withdrawal-item {
        padding: 10px;
        border-bottom: 1px solid #d4e4f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .withdrawal-item:last-child {
        border-bottom: none;
    }
    .withdrawal-type {
        font-weight: bold;
        flex: 1;
    }
    .withdrawal-amount {
        color: var(--danger-color);
        font-weight: bold;
        margin: 0 15px;
    }
    .withdrawal-date {
        font-size: 0.85em;
        color: #666;
        flex: 1;
    }
    .withdrawal-actions {
        display: flex;
        gap: 5px;
    }
    .delete-btn {
        background: var(--danger-color);
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .clear-all-btn {
        background: var(--danger-color);
        color: white;
        border: none;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 0.85em;
        cursor: pointer;
    }
    .alert {
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
        text-align: center;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card nile-blue-theme">
            <div class="card-header align-middle">
                <h3><i class="fa fa-pie-chart"></i> PPP Secrets
                    &nbsp; | &nbsp; <a href="./?ppp=addsecret&session=<?= $session; ?>" class="btn-add" title="Add Secrets"><i class="fa fa-user-plus"></i> Add New User</a>
                </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body" style="background-color: var(--light-bg);">
                <!-- إشعارات -->
                <?php if (isset($_SESSION['withdraw_success'])): ?>
                    <div class="alert alert-success">
                        تم سحب مبلغ <?= number_format($_SESSION['withdraw_success']) ?> بنجاح
                    </div>
                    <?php unset($_SESSION['withdraw_success']); ?>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['withdraw_error'])): ?>
                    <div class="alert alert-danger">
                        <?= $_SESSION['withdraw_error'] ?>
                    </div>
                    <?php unset($_SESSION['withdraw_error']); ?>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-6 pd-t-5 pd-b-5">
                        <div class="input-group">
                            <div class="input-group-4 col-box-4">
                                <input id="filterTable" type="text" style="padding:5.8px; border-radius: 20px; border: 1px solid #2a5298;" class="group-item group-item-l" placeholder="<?= $_search ?>">
                            </div>
                            <div class="input-group-4 col-box-4">
                                <select style="padding:5px; border-radius: 20px; border: 1px solid #2a5298;" class="group-item group-item-m" onchange="location = this.value; loader()" title="Filter by Profile">
                                    <option><?= $_profile ?> </option>
                                    <option value="./?ppp=secrets&profile=all&session=<?= $session; ?>">
                                        <?= $_show_all ?></option>
                                    <?php
                                    for ($i = 0; $i < $TotalReg2; $i++) {
                                        $profile = $getprofile[$i];
                                        echo "<option value='./?ppp=secrets&profile=" . $profile['name'] . "&session=" . $session . "'>" . $profile['name'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 pd-t-5 pd-b-5 text-right">
                        <span class="badge bg-success" style="font-size: 16px;">
                            <i class="fa fa-credit-card"></i> Total Paid: <?= number_format($totalPaid) ?>
                        </span>
                        <span class="badge bg-warning" style="font-size: 16px; margin-left: 10px;">
                            <i class="fa fa-minus-circle"></i> Withdrawn: <?= number_format($totalWithdrawn) ?>
                        </span>
                        <span class="badge bg-info" style="font-size: 16px; margin-left: 10px;">
                            <i class="fa fa-money"></i> Net Paid: <?= number_format($netPaid) ?>
                        </span>
                        <span class="badge bg-danger" style="font-size: 16px; margin-left: 10px;">
                            <i class="fa fa-exclamation-triangle"></i> Total Debt: <?= number_format($totalDebt) ?>
                        </span>
                        
                        <!-- زر سحب المبلغ -->
                        <div class="withdraw-container">
                            <button id="withdrawBtn" class="badge bg-info" style="font-size: 16px; margin-left: 10px; border-radius: 20px; padding: 8px 15px; border: none; cursor: pointer;">
                                <i class="fa fa-money"></i> سحب مبلغ
                            </button>
                            
                            <!-- القائمة المنسدلة -->
                            <div id="withdrawDropdown" class="withdraw-dropdown" style="display: none;">
                                <form id="withdrawForm" method="post">
                                    <label for="withdrawAmount">المبلغ:</label>
                                    <input type="number" id="withdrawAmount" name="withdrawAmount" placeholder="أدخل المبلغ" required>
                                    
                                    <label for="withdrawType">نوع السحب:</label>
                                    <select id="withdrawType" name="withdrawType" required>
                                        <option value="تسديد">تسديد</option>
                                        <option value="عتاد شبكة">عتاد شبكة</option>
                                        <option value="تصليح">تصليح</option>
                                        <option value="مصروف">مصروف</option>
                                    </select>
                                    
                                    <button type="submit" id="confirmWithdraw">موافق</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                
                <!-- تاريخ السحوبات -->
                <?php if (!empty($withdrawals)): ?>
                <div class="withdrawal-history">
                    <div class="withdrawal-header">
                        <h4><i class="fa fa-history"></i> تاريخ السحوبات</h4>
                        <form method="post" onsubmit="return confirm('هل أنت متأكد من حذف جميع السحوبات؟');">
                            <button type="submit" name="clearAllWithdrawals" class="clear-all-btn">
                                <i class="fa fa-trash"></i> حذف الكل
                            </button>
                        </form>
                    </div>
                    
                    <?php foreach ($withdrawals as $withdrawal): ?>
                    <div class="withdrawal-item">
                        <div class="withdrawal-type"><?= $withdrawal['type'] ?></div>
                        <div class="withdrawal-amount">-<?= number_format($withdrawal['amount']) ?></div>
                        <div class="withdrawal-date"><?= $withdrawal['date'] ?></div>
                        <div class="withdrawal-actions">
                            <form method="post" onsubmit="return confirm('هل أنت متأكد من حذف هذه السحوبة؟');">
                                <input type="hidden" name="deleteWithdrawal" value="<?= $withdrawal['id'] ?>">
                                <button type="submit" class="delete-btn">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <div class="overflow box-bordered" style="max-height: 75vh">
                    <table id="dataTable" class="table table-bordered table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th style="min-width:50px;" class="text-center">
                                    <?php
                                    if ($countsecret < 2) {
                                        echo "<i class='fa fa-user'></i> $countsecret item";
                                    } elseif ($countsecret > 1) {
                                        echo "<i class='fa fa-users'></i> $countsecret items";
                                    }
                                    ?></th>
                                <th class="align-middle"><?= $_name ?></th>
                                <th class="align-middle">Password</th>
                                <th class="align-middle">Service</th>
                                <th class="align-middle">Caller Id</th>
                                <th class="align-middle">Profile</th>
                                <th class="align-middle">Local Address</th>
                                <th class="align-middle">Remote Address</th>
                                <th class="align-middle">Last<br>Logged<br>Out</th>
                                <th class="align-middle">Payment Status</th>
                                <th class="align-middle">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            for ($i = 0; $i < $TotalReg; $i++) {
                                $secretdetail = $getsecret[$i];
                                $sid = $secretdetail['.id'];
                                $sname = $secretdetail['name'];
                                $password = $secretdetail['password'];
                                $service = $secretdetail['service'];
                                $callerid = $secretdetail['caller-id'];
                                $profile = $secretdetail['profile'];
                                $localaddress = $secretdetail['local-address'];
                                $remoteaddress = $secretdetail['remote-address'];
                                $lastloggedout = $secretdetail['last-logged-out'];
                                $sdisabled = $secretdetail['disabled'];
                                $comment = isset($secretdetail['comment']) ? $secretdetail['comment'] : '';
                                
                                $paymentStatus = 'N/A';
                                $amount = 0;
                                if (preg_match('/Payment:(\w+);Amount:(\d+);/', $comment, $matches)) {
                                    $paymentStatus = $matches[1];
                                    $amount = $matches[2];
                                }
                            ?>
                                <tr>
                                    <td style='text-align:center;'><i class='fa fa-minus-square text-danger pointer' onclick="if(confirm('Are you sure to delete secret (<?= $sname; ?>)?')){loadpage('./?remove-pppsecret=<?= $sid; ?>&rempname=<?= $sname; ?>&session=<?= $session; ?>')}else{}" title='Remove <?= $sname; ?>'></i>&nbsp&nbsp&nbsp
                                        <?php
                                        echo "<a title='Open secret by profil " . $sname . "'  href='./?ppp=profiles&profile=" . $profile . "&session=" . $session . "'><i class='fa fa-users text-info'></i></a>&nbsp&nbsp&nbsp";
                                        if ($sdisabled == "true") {
                                            $sprocess = "'./?enable-pppsecret=" . $sid . "&secretsheduler=" . $sname . "&session=" . $session . "'";
                                            echo '<span class="text-warning pointer" title="Enable User ' . $sname . '"  onclick="loadpage(' . $sprocess . ')"><i class="fa fa-lock "></i></span>';
                                        } else {
                                            $sprocess = "'./?disable-pppsecret=" . $sid . "&secretsheduler=" . $sname . "&session=" . $session . "'";
                                            echo '<span class="text-success pointer" title="Disable User ' . $sname . '"  onclick="loadpage(' . $sprocess . ')"><i class="fa fa-unlock "></i></span>';
                                        }
                                        ?>
                                    </td>
                                <?php
                                    echo "<td><a title='Open User secret " . $sname . "' href='./?secret=" . $sid . "&schedulerbyname=" . $sname . "&session=" . $session . "'><i class='fa fa-edit text-primary'></i> $sname</a></td>";
                                    echo "<td><i class='fa fa-key text-secondary'></i> " . $password . "</td>";
                                    echo "<td>" . $service . "</td>";
                                    echo "<td>" . $callerid . "</td>";
                                    echo "<td><span class='badge' style='background: var(--secondary-bg); color: white;'>" . $profile . "</span></td>";
                                    echo "<td>" . $localaddress . "</td>";
                                    echo "<td>" . $remoteaddress . "</td>";
                                    echo "<td><i class='fa fa-clock-o'></i> " . $lastloggedout . "</td>";
                                    echo "<td><span class='badge " . ($paymentStatus == 'paid' ? 'bg-success' : 'bg-danger') . "'>" . ucfirst($paymentStatus) . "</span></td>";
                                    echo "<td><strong>" . number_format($amount) . "</strong></td>";
                                    echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                تطوير جميل المصطفى©
            </div>
        </div>
    </div>
</div>

<script>
// متغيرات عامة
let withdrawDropdown = document.getElementById('withdrawDropdown');
let withdrawBtn = document.getElementById('withdrawBtn');
let withdrawForm = document.getElementById('withdrawForm');

// إظهار/إخفاء القائمة المنسدلة
withdrawBtn.addEventListener('click', function(e) {
    e.stopPropagation();
    withdrawDropdown.style.display = withdrawDropdown.style.display === 'block' ? 'none' : 'block';
});

// إغلاق القائمة عند النقر خارجها
document.addEventListener('click', function(e) {
    if (!withdrawDropdown.contains(e.target) && e.target !== withdrawBtn) {
        withdrawDropdown.style.display = 'none';
    }
});

// التحقق من المبلغ قبل الإرسال
withdrawForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let amountInput = document.getElementById('withdrawAmount');
    let amount = parseFloat(amountInput.value);
    let netPaid = parseFloat(<?= $netPaid ?>);
    
    // التحقق من صحة المبلغ
    if (isNaN(amount)) {
        alert('الرجاء إدخال مبلغ صحيح');
        return;
    }
    
    if (amount <= 0) {
        alert('الرجاء إدخال مبلغ أكبر من الصفر');
        return;
    }
    
    // التحقق من أن المبلغ لا يتجاوز الإجمالي
    if (amount > netPaid) {
        alert('المبلغ المسحوب أكبر من إجمالي المدفوعات المتاح');
        return;
    }
    
    // إرسال النموذج
    this.submit();
});
</script>