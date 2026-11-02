<?php
    #[\AllowDynamicProperties]
    class AttendanceService
    {

        public static function checkJoinInMonth($date_probationstart, $now) {
            // Chuyển đổi hai mốc ngày thành đối tượng DateTime
            $probationDate = new DateTime($date_probationstart);
            $currentDate = new DateTime($now);

            // Kiểm tra cùng tháng và năm
            $sameMonthYear = $probationDate->format('Y') === $currentDate->format('Y') &&
                $probationDate->format('m') === $currentDate->format('m');

            // Kiểm tra probation start day có <= 15
            $dayOfProbationStart = (int)$probationDate->format('d');
            $isDayValid = Num($dayOfProbationStart) <= 15;

            // Kết hợp hai điều kiện
            return $sameMonthYear;
        }

        public static function calculateAnnual($ofYear, $userid = null){

            global $ANNUAL_LEAVE_TYPE_ID;

            $preYear = Num($ofYear) - 1;
            $first_day = $ofYear.'-01-01';
            $lasted_day = $ofYear.'-12-31';


            $sql_prev = "
                SELECT * 
                FROM annual_leaves
                WHERE of_year='$preYear'
                
            ";

            if(!empty($userid)) {$sql_prev .= " AND user_id='$userid'"; }

            $list_prev = BaseService::pluck($sql_prev, 'remain', 'user_id');

            $sqlUserLeaveInYear = " SELECT sum(leaveamount) as total_leave_hours, userid FROM `tbluserleaves` WHERE leavetypeid = $ANNUAL_LEAVE_TYPE_ID AND approved = 1 AND leavedate >= '$ofYear-01-01' AND leavedate <= '$ofYear-12-31' ";

            if(!empty($userid)) {$sqlUserLeaveInYear .= " AND userid='$userid'"; }
            $sqlUserLeaveInYear .= " GROUP BY userid";
            $listUserLeaveInYear = self::convertKeyData($sqlUserLeaveInYear, 'userid');

            $sqlUser = " SELECT userid, realname, joindate, probationstart FROM `tblusers` WHERE userid <> 'admin' AND (`terminatedate`='' OR `terminatedate`='0000-00-00' OR `terminatedate` >= '$lasted_day') ";
            if(!empty($userid)) {$sqlUser .= " AND userid='$userid'"; }
            $listUser = BaseService::getList($sqlUser);

            $sqlAnnualLeave = " SELECT * FROM `annual_leaves` WHERE `of_year` = '$ofYear' ";
            if(!empty($userid)) {$sqlAnnualLeave .= " AND user_id='$userid'"; }
            $listAnnualLeave = BaseService::pluck($sqlAnnualLeave, 'id', 'user_id');


            $list = array();
            foreach ($listUser as $user) {
                $userid = $user['userid'];
                $probationStart = $user['probationstart'];
                $annual_increase = self::calculateAnnualLeaveDays($probationStart, $ofYear);
                $pre_remain = isset($list_prev[$userid]) ? $list_prev[$userid] : 0;
                $total_leave_hours = isset($listUserLeaveInYear[$userid]) ? $listUserLeaveInYear[$userid]['total_leave_hours'] : 0;
                $amount  = Num($annual_increase) + Num($pre_remain);
                $used_amount = Num($total_leave_hours) / 8;
                $remain = Num($amount) - Num($used_amount);

                $data_leave = array(
                    'user_id' => $userid,
                    'of_year' => $ofYear,
                    'amount' => $amount,
                    'used_amount' => $used_amount,
                    'remain' => $remain,
                );

                $id = isset($listAnnualLeave[$userid]) ? $listAnnualLeave[$userid] : null;

                if(!empty($id)) {
                    $data_leave['id'] = $id;
                }

                $list[] = $data_leave;

            }

            foreach ($list as $key => $value) {
                if(isset($value['id'])){
                    DBService::table('annual_leaves')->update($value['id'], $value, 'id');
                }else{
                    DBService::table('annual_leaves')->insert($value);
                }
            }

            return true;
        }

        public static function calculateAnnualLeaveDays($joinDate, $yearToCalculate) {
            // Chuyển ngày vào làm thành DateTime
            $joinDateTime = new DateTime($joinDate);
            $yearStartDate = new DateTime("$yearToCalculate-01-01");
            $yearEndDate = new DateTime("$yearToCalculate-12-31");

            // Nếu ngày vào làm sau năm tính, lấy tháng của năm tính (2024)
            if ($joinDateTime > $yearEndDate) {
                // Nếu vào làm sau cả năm tính thì không có ngày phép nào
                return 0;
            }

            // Ngày vào làm tính cho năm phép (lấy ngày vào làm hoặc đầu năm nếu trước đó)
            $workingStartDate = ($joinDateTime > $yearStartDate) ? $joinDateTime : $yearStartDate;

            $monthToStart = (int)$workingStartDate->format('m');
            $dayToStart   = (int)$workingStartDate->format('d');

            $totalLeaveDays = 0;

            // Lặp từng tháng từ tháng hiện tại trở đi trong năm tính phép
            for ($month = $monthToStart; Num($month) <= 12; $month++) {
                // Tháng vào làm và ngày <= 15 mới được tính
                if ($month === $monthToStart && Num($dayToStart) > 15) {
                    continue; // Không tính nếu tháng vào làm nhưng ngày > 15
                }
                $totalLeaveDays++;
            }

            return $totalLeaveDays;
        }

        public static function convertKeyData($sql, $column = 'code'){
            $list = BaseService::getList($sql);
            $arr = array();
            foreach ($list as $key => $item){
                $arr[$item[$column]] = $item;
            }
            return $arr;
        }

    }
?>