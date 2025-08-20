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
session_start();
error_reporting(0);
if (!isset($_SESSION["mikhmon"])) {
    header("Location:../admin.php?id=login");
} else {
    $getprofile = $API->comm("/ppp/profile/print");
    date_default_timezone_set('Asia/Damascus');
    $hariini = strtolower(date('M/d/Y H:i:s'));

    if (isset($_POST['name'])) {
        $name = preg_replace('/\s+/', '-', $_POST['name']);
        $password = $_POST['password'];
        $service = $_POST['service'];
        $callerid = $_POST['callerid'];
        $profile = $_POST['profile'];
        $interval = $_POST['interval'];
        $paymentStatus = $_POST['payment_status'];
        $pricePerMB = (int)$_POST['price_per_mb'];
        
        date_default_timezone_set('Asia/Jakarta');
        $hari = date('d/M/Y');
        $hariini = strtolower(date('M/d/Y H:i:s'));

        // Calculate amount based on profile MB
        $profileMB = 0;
        foreach ($getprofile as $prof) {
            if ($prof['name'] == $profile) {
                if (preg_match('/(\d+)MB/i', $prof['name'], $matches)) {
                    $profileMB = (int)$matches[1];
                }
                break;
            }
        }
        $amount = $profileMB * $pricePerMB;

        // Store payment info in standardized comment format
        $comment = "Payment:$paymentStatus;Amount:$amount;Date:$hariini;PricePerMB:$pricePerMB;";

        $on_event = "/ppp secret set disabled=yes [/ppp secret find name=" . $name . "] \r /system scheduler disable [find name=" . $name . "]";

        $API->comm("/ppp/secret/add", array(
            "name" => $name,
            "password" => $password,
            "service" => $service,
            "caller-id" => $callerid,
            "profile" => $profile,
            "comment" => $comment
        ));

        $API->comm("/system/scheduler/add", array(
            "name" => $name,
            "start-date" => $start_date,
            "start-time" => $start_time,
            "interval" => $interval,
            "on-event" => $on_event,
        ));

        echo "<script>window.location='./?ppp=secrets&session=" . $session . "'</script>";
    }
}
?>
<style>
/* Nile Blue Daisy Theme */
body {
    background: linear-gradient(135deg, #1a3a6c 0%, #3a6ea5 100%);
    background-attachment: fixed;
    color: #333;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(0, 0, 50, 0.3);
    overflow: hidden;
    margin-bottom: 25px;
    background: rgba(255, 255, 255, 0.95);
}
.card-header {
    background: linear-gradient(to right, #1a3a6c, #2a5a8c);
    color: white !important;
    border-bottom: 3px solid #4a90e2;
    padding: 15px 20px;
    border-radius: 12px 12px 0 0 !important;
}
.card-header h3 {
    margin: 0;
    font-weight: 600;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}
.card-body {
    padding: 25px;
}
.table {
    margin-bottom: 0;
}
.table tr {
    transition: all 0.3s ease;
}
.table tr:hover {
    background-color: rgba(26, 58, 108, 0.05) !important;
}
.form-control {
    border: 2px solid #d1e3f6;
    border-radius: 8px;
    padding: 10px 15px;
    transition: border 0.3s;
    background: #f8fbff;
}
.form-control:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 0.2rem rgba(26, 58, 108, 0.25);
}
.btn {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
}
.btn.bg-primary {
    background: linear-gradient(to right, #1a3a6c, #2a5a8c);
}
.btn.bg-warning {
    background: linear-gradient(to right, #e67e22, #d35400);
}
.btn.bg-primary:hover {
    background: linear-gradient(to right, #2a5a8c, #3a6a9c);
}
.btn.bg-warning:hover {
    background: linear-gradient(to right, #d35400, #c0392b);
}
.card-footer {
    background: #1a3a6c;
    color: white;
    padding: 15px;
    text-align: center;
    font-weight: 500;
    border-radius: 0 0 12px 12px;
    border-top: 2px solid #4a90e2;
    font-size: 14px;
}
#loader {
    color: #fff;
    font-weight: 300;
}
</style>

<div class="row">
    <div class="col-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-plus"></i> اضافة مشترك بروبند <small id="loader" style="display: none;"><i><i class='fa fa-circle-o-notch fa-spin'></i> معالجة...</i></small></h3>
            </div>
            <div class="card-body">
                <form autocomplete="off" method="post" action="">
                    <div class="mb-4">
                        <a class="btn bg-warning" href="./?ppp=secrets&session=<?= $session; ?>"><i class="fa fa-close btn-mrg"></i> <?= $_close ?></a>
                        <button type="submit" name="save" class="btn bg-primary btn-mrg"><i class="fa fa-save btn-mrg"></i> <?= $_save ?></button>
                    </div>
                    <table class="table table-hover">
                        <tr>
                            <td class="align-middle" style="width: 30%;"><?= $_name ?></td>
                            <td><input class="form-control" type="text" onchange="remSpace();" autocomplete="off" name="name" value="" required autofocus></td>
                        </tr>
                        <tr>
                            <td class="align-middle">كلمة السر</td>
                            <td><input class="form-control" type="text" autocomplete="off" name="password" required></td>
                        </tr>
                        <tr>
                            <td class="align-middle">نوع الخدمة</td>
                            <td>
                                <select class="form-control" name="service" required>
                                    <option value="any">any</option>
                                    <option value="async">async</option>
                                    <option value="l2tp">l2tp</option>
                                    <option value="ovpn">ovpn</option>
                                    <option value="pppoe">بروبند</option>
                                    <option value="pptp">pptp</option>
                                    <option value="sstp">sstp</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="align-middle">الاسم</td>
                            <td><input class="form-control" type="text" autocomplete="off" name="callerid"></td>
                        </tr>
                        <tr>
                            <td class="align-middle">الملف</td>
                            <td>
                                <select class="form-control" name="profile" required>
                                    <?php foreach ($getprofile as $profile): ?>
                                        <option value="<?= $profile['name'] ?>"><?= $profile['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="align-middle">السعر</td>
                            <td><input class="form-control" type="number" name="price_per_mb" value="1000" min="1" required></td>
                        </tr>
                        <tr>
                            <td class="align-middle">حالة الدفع</td>
                            <td>
                                <select class="form-control" name="payment_status" required>
                                    <option value="paid">مدفوع</option>
                                    <option value="unpaid">غير مدفوع</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="align-middle">الوقت</td>
                            <td><input class="form-control" placeholder="example: 30d" type="text" autocomplete="off" name="interval"></td>
                        </tr>
                    </table>
                </form>
            </div>
            <div class="card-footer">
                تطوير جميل المصطفى©
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
function remSpace() {
    var upName = document.getElementsByName("name")[0];
    upName.value = upName.value.replace(/\s/g, "-");
    upName.focus();
}
</script>