<?php
#[\AllowDynamicProperties]
class BaseService
{

    public static function convertDataToSql($table, $data = array(), $primaryField = "id", $extra = array()){

        $fields = array_keys($data);
        $primaryKey = isset($data[$primaryField]) ? $data[$primaryField] : null;
        $sql = "";
        if($primaryKey){

            $index = array_search($primaryField, $fields);
            unset($fields[$index]);

            $sql = " UPDATE `$table` SET ";

            foreach ($fields as $key => $field){

                $value = trim($data[$field]);

                $sql .= Num($key) == 1 ? " `$field`='$value' " : " ,`$field`='$value' ";
            }

            $sql .= " WHERE `$table`.`$primaryField` = '$primaryKey'; ";
        }else{

            $strColumns = "`".implode('`,`', $fields)."`";

            $sql = " INSERT INTO `$table`($strColumns) VALUES ( ";

            foreach ($fields as $key => $field){

                $value = trim($data[$field]);

                $sql .= $key == count($fields) - 1 ? " '$value' " : " '$value', ";
            }

            $sql .= " ); ";
        }

        return $sql;

    }

    public static function renderDataList($listData, $field = null, $duplicate = false, $extra = array()){
        $field = $field ? $field : 'userid';
        $arr = array();
        $childList = $duplicate ? $listData : array();

        foreach ($listData as $key => $item){

            if($duplicate){
                $child = array();
                foreach ($childList as $cKey => $cItem){
                    if($cItem[$field] == $item[$field]){
                        $child[] = $cItem;
                        unset($childList[$cKey]);
                    }
                }


            }else{
                if(isset($arr[$item[$field]])){continue;}
                $child = $item;
            }

            $exist = isset($arr[$item[$field]]) ? true : false;

            if($exist){continue;}

            $arr[$item[$field]] = $child;
            unset($listData[$key]);

        }

        return $arr;
    }

    public static function renderDataListByCustomField($listData, $customField, $duplicate = false, $extra = array()){
        $customField = $customField ? $customField : array();
        $arr = array();
        $childList = $duplicate ? $listData : array();

        foreach ($listData as $key => $item){

            $str_field = '';
            foreach ($customField as $cfKey => $cf){
                $str_field .= $cfKey ? "_".$item[$cf]: $item[$cf];
            }

            if($duplicate){
                $child = array();
                /*foreach ($childList as $cKey => $cItem){
                    if($cItem[$field] == $item[$field]){
                        $child[] = $cItem;
                        unset($childList[$cKey]);
                    }
                }*/


            }else{
                $child = $item;
            }

            $exist = isset($arr[$str_field]) ? true : false;

            if($exist){continue;}

            $arr[$str_field] = $child;
            unset($listData[$key]);

        }

        return $arr;
    }


    public static function convertResult($result, $filter = null){
        $list = array();

        while($row = DB_fetch_array($result)){
            $size = sizeof($row) / 2;
            for($j = 0; $j < $size; $j++){
                unset($row[$j]);
            }

            if($filter){
                array_push($list, $row[$filter]);
            }else{
                array_push($list, $row);
            }
        }

        return $list;
    }

    /**
     * @param $sql
     * @param null $convert : this is field make key
     * @param bool $render
     * @param bool $duplicate
     * @param array $extra
     * @return array
     */
    public static function getList($sql, $convert = null, $render = false, $duplicate = false, $extra = array()){
        global $db;
        $result = DB_query($sql, $db);
        $list = self::convertResult($result, $convert);
        DB_free_result($result);

        if($render){
            $custom_field = isset($extra['custom_field']) ? $extra['custom_field'] : array();
            $list = count($custom_field) ? self::renderDataListByCustomField($list, $custom_field, $duplicate, $extra)
                : self::renderDataList($list, $duplicate);
        }

        return $list;
    }

    public static function convertKeyData($sql, $column = 'code'){
        $list = self::getList($sql);
        $arr = array();
        foreach ($list as $key => $item){
            $arr[$item[$column]] = $item;
        }
        return $arr;
    }

    public static function first($sql){
        global $db;
        $result = DB_query($sql, $db);
        $row = DB_fetch_array($result);
        if($result){
            DB_free_result($result);
        }
        return $row;
    }

    public static function renderListKey($sql, $key = 'code', $value = 'id'){
        $list = self::getList($sql);

        $arr = array();
        foreach ($list as $item){
            $arr[$item[$key]] = $item[$value];
        }
        return $arr;
    }

    public static function reformatDate($inputDate, $inputFormat = "d/m/Y"){

        $outputFormat = "Y-m-d";   // Desired output format

        // Create a DateTime object from the input date string
        $dateTime = DateTime::createFromFormat($inputFormat, $inputDate);

        // Check for errors during parsing
        if ($dateTime === false) {
            return '';
        } else {
            // Format the date according to the output format
            $formattedDate = $dateTime->format($outputFormat);
            return $formattedDate; // Output: August 23, 2023
        }
    }


    public static function renderDataForGrid($sql, $sqlCount, $start = null, $limit = null)
    {
        global $db;

        $resultCount  = DB_query($sqlCount, $db);
        $rowCount     = DB_fetch_array($resultCount);
        $totalRecords = isset($rowCount['total']) ? $rowCount['total'] : 0;

        if ($start !== null && $limit !== null) {
            $sql .= "LIMIT " . $start . ", " . $limit;
        }
        $results = DB_query($sql, $db);

        $data = self::convertResults(DB_query($sql, $db));
        DB_free_result($results);

        return self::responseGrid($totalRecords, $data);
    }

    public static function convertResults($results)
    {
        $data = array();
        while($row = DB_fetch_array($results)){
            foreach ($row as $key => $value) {
                if (is_numeric($key)) {
                    unset($row[$key]);
                    continue;
                }
                if(is_numeric($value)) {
                    if(!is_int($value)){
                        $row[$key] = $value;
                    }else{
                        $row[$key] = (int) $value;
                    }

                }
            }
            array_push($data, $row);
        }
        return $data;
    }

    public static function responseGrid($totalRecord, $data)
    {
        $resp = array(
            'success' => true,
            'results' => $totalRecord,
            'rows'    => $data
        );

        return json_encode($resp);
    }

    public static function pluck($sql, $fieldValue, $fieldKey = null, $isGroupByKey = false)
    {
        global $db;
        $result = DB_query($sql, $db);

        $data = array();

        while ($row = DB_fetch_array($result)) {
            $rValue = $row[$fieldValue];
            if (empty($fieldKey)) {
                $data[] = $rValue;
            } else {
                $rKey = $row[$fieldKey];
                if ($isGroupByKey) {
                    $data[$rKey][] = $rValue;
                } else {
                    $data[$rKey] = $rValue;
                }
            }
        }

        if ($result) {
            DB_free_result($result);
        }

        return $data;
    }

    public static function mapArray($keys, $values){
        return array_intersect_key($values, array_fill_keys($keys, null));
    }

    public static function processAnnualLeave($salaryPeriodId, $employeeID = null){

        global $ANNUAL_LEAVE_TYPE_ID;

        $sqlSalaryPeriod = " SELECT * FROM `tblsalaryperiods` WHERE `salaryperiodid`=$salaryPeriodId ";
        $salaryPeriod = self::first($sqlSalaryPeriod);

        $fromDate = isset($salaryPeriod['fromdate']) ? $salaryPeriod['fromdate'] : '';
        $toDate = isset($salaryPeriod['todate']) ? $salaryPeriod['todate'] : '';

        $objFromDate = new DateTime($fromDate);
        $ofMonth = $objFromDate->format('m');
        $ofYear = $objFromDate->format('Y');

        $preMonth = Num($ofMonth) == 1 ? 12 : Num($ofMonth) - 1;
        $preYear = Num($ofMonth) == 1 ? Num($ofYear) - 1 : $ofYear;

        $first_day = $ofYear.'-01-01';
        $lasted_day = $ofYear.'-12-31';

        $sqlUser = " SELECT userid, realname, joindate, probationstart FROM `tblusers` WHERE userid <> 'admin' AND (`terminatedate`='' OR `terminatedate`='0000-00-00' OR `terminatedate` >= '$fromDate') ";

        $sqlLeaveHistoryPre = " SELECT * FROM `annual_leave_histories` WHERE `of_month` = '$preMonth' AND `of_year` = '$preYear' ";
        $sqlLeaveHistory = " SELECT * FROM `annual_leave_histories` WHERE `of_month` = '$ofMonth' AND `of_year` = '$ofYear' ";
        $sqlUserLeave = " SELECT sum(leaveamount) as total_leave_hours, userid FROM `tbluserleaves` WHERE leavetypeid = $ANNUAL_LEAVE_TYPE_ID AND approved = 1 AND leavedate >= '$first_day' AND leavedate <= '$lasted_day' ";
        $sqlUserLeaveInMonth = " SELECT sum(leaveamount) as total_leave_hours, userid FROM `tbluserleaves` WHERE leavetypeid = $ANNUAL_LEAVE_TYPE_ID AND approved = 1 AND leavedate >= '$fromDate' AND leavedate <= '$toDate' ";

        $sqlAnnualIncrease = " SELECT * FROM tbl_annual_increase WHERE month='$ofMonth' AND year='$ofYear' ";

        if($employeeID != ""){
            $sqlLeaveHistoryPre .= " AND user_id = '$employeeID' ";
            $sqlLeaveHistory .= " AND user_id = '$employeeID' ";
            $sqlUserLeave .= " AND userid = '$employeeID' ";
            $sqlUserLeaveInMonth .= " AND userid = '$employeeID' ";
            $sqlUser .= " AND userid = '$employeeID' ";
            $sqlAnnualIncrease .= " AND user_id = '$employeeID' ";
        }

        $sqlUserLeave .= " GROUP BY userid ";
        $sqlUserLeaveInMonth .= " GROUP BY userid ";

        $listLeaveHistoryPre = self::convertKeyData($sqlLeaveHistoryPre, 'user_id');
        $listLeaveHistory = self::convertKeyData($sqlLeaveHistory, 'user_id');
        $listUserLeave = self::convertKeyData($sqlUserLeave, 'userid');
        $listUserLeaveInMonth = self::convertKeyData($sqlUserLeaveInMonth, 'userid');
        $listAnnualIncrease = self::convertKeyData($sqlAnnualIncrease, 'user_id');

        $listUser = self::getList($sqlUser);

        $count = 0;
        foreach ($listUser as $user) {
            $userid = $user['userid'];

            /**
             * Tính toán số liệu phép năm của tháng hiện tại.
             * Nếu tháng > 1 thì lấy amount = remain tháng trước
             * Nếu tháng = 1 thì số liệu amount = dữ liệu import
             */

            if(Num($ofMonth) == 1){
                $dataLeaveHistory = isset($listLeaveHistory[$userid]) ? $listLeaveHistory[$userid] : array();
            }else{
                $dataLeaveHistory = isset($listLeaveHistoryPre[$userid]) ? $listLeaveHistoryPre[$userid] : array();
            }

            $amount = isset($dataLeaveHistory['amount']) ? $dataLeaveHistory['amount'] : 0;
            $used_amount_hours = isset($listUserLeaveInMonth[$userid]['total_leave_hours']) ? $listUserLeaveInMonth[$userid]['total_leave_hours'] : 0;
            $used_amount = round(Num($used_amount_hours) / 8, 1);
           
            $amount_increase = isset($listAnnualIncrease[$userid]['annual_increase']) ? $listAnnualIncrease[$userid]['annual_increase'] : 0;
            $remain = (Num($amount) + Num($amount_increase)) - Num($used_amount);

            $id = isset($listLeaveHistory[$userid]['id']) ? $listLeaveHistory[$userid]['id'] : null;

            if(!empty($id)){
                DBService::table('annual_leave_histories')->update($id, array(
                    'amount'            => $amount,
                    'amount_increase'   => $amount_increase,
                    'used_amount'       => $used_amount,
                    'remain'            => $remain,
                    'note'              => 'CREATE_BY_PROCESS',
                    'updated_at'        => date('Y-m-d H:i:s'),
                ));
            }else{
                DBService::table('annual_leave_histories')->insert(array(
                    'user_id'           => $userid,
                    'of_year'           => $ofYear,
                    'of_month'          => $ofMonth,
                    'amount'            => $amount,
                    'amount_increase'   => $amount_increase,
                    'used_amount'       => $used_amount,
                    'remain'            => $remain,
                    'note'              => 'CREATE_BY_PROCESS',
                ));
            }

            $count++;

            self::processAnnualLeaveByYear($ofYear, $ofMonth, $userid);

        }

        return array(
            'success' => true,
            'count' => $count
        );

    }

    public static function processAnnualLeaveByYear($ofYear, $ofMonth = null, $employeeID = null){

        if(empty($ofMonth)){
            $ofMonth = 12;
        }

        $fromDate = $ofYear.'-01-01';

        $sqlAnnualLeave = " SELECT * FROM `annual_leaves` WHERE of_year = '$ofYear' ";
        $sqlUser = " SELECT userid, realname, joindate, probationstart FROM `tblusers` WHERE userid <> 'admin' AND (`terminatedate`='' OR `terminatedate`='0000-00-00' OR `terminatedate` >= '$fromDate') ";
        $sqlLeaveHistory = " SELECT * FROM `annual_leave_histories` WHERE `of_month` = '$ofMonth' AND `of_year` = '$ofYear' ";
        $sqlLeaveHistorySummaries = " SELECT sum(used_amount) as total_used_amount, sum(amount_increase) as total_amount_increase, user_id FROM `annual_leave_histories` WHERE of_year = '$ofYear' and of_month <= '$ofMonth'  ";


        if($employeeID != ""){
            $sqlLeaveHistory .= " AND user_id = '$employeeID' ";
            $sqlLeaveHistorySummaries .= " AND user_id = '$employeeID' ";
            $sqlUser .= " AND userid = '$employeeID' ";
            $sqlAnnualLeave .= " AND user_id = '$employeeID' ";
        }

        $sqlLeaveHistorySummaries .= " GROUP BY user_id ";

        $listLeaveHistory = self::convertKeyData($sqlLeaveHistory, 'user_id');
        $listLeaveHistorySummaries = self::convertKeyData($sqlLeaveHistorySummaries, 'user_id');
        $listAnnualLeave = self::convertKeyData($sqlAnnualLeave, 'user_id');

        $listUser = self::getList($sqlUser);

        $count = 0;
        foreach ($listUser as $user) {
            $userid = $user['userid'];

            $leaveHistorySummaries = isset($listLeaveHistorySummaries[$userid]) ? $listLeaveHistorySummaries[$userid] : array();

            $total_used_amount = isset($leaveHistorySummaries['total_used_amount'] )? $leaveHistorySummaries['total_used_amount'] : 0;
            $total_amount_increase = isset($leaveHistorySummaries['total_amount_increase']) ? $leaveHistorySummaries['total_amount_increase'] : 0;

            $sqlOpeningBalance = " SELECT * FROM `annual_leave_histories` WHERE `user_id` = '$userid' AND `of_year` = '$ofYear' ORDER BY of_month ASC  ";
            $opening_balance_data = BaseService::first($sqlOpeningBalance);
            $opening_balance = isset($opening_balance_data['amount']) ? $opening_balance_data['amount'] : 0;

            /**
             * Amount của năm khi process lại bằng opening_balance(Số đầu kỳ của năm) + total_amount_increase.
             * Remain của năm khi process lại bằng remain của tháng đang tính.
             */
            $amount = Num($opening_balance) + Num($total_amount_increase);
            $remain = Num($amount) - Num($total_used_amount);


            $id = isset($listAnnualLeave[$userid]['id']) ? $listAnnualLeave[$userid]['id'] : null;

            if(!empty($id)){
                DBService::table('annual_leaves')->update($id, array(
                    'opening_balance'   => $opening_balance,
                    'amount'            => $amount,
                    'total_increase'    => $total_amount_increase,
                    'used_amount'       => $total_used_amount,
                    'remain'            => $remain,
                    'note'              => 'CREATE_BY_PROCESS',
                    'updated_at'        => date('Y-m-d H:i:s'),
                ));
            }else{
                DBService::table('annual_leaves')->insert(array(
                    'user_id'           => $userid,
                    'of_year'           => $ofYear,
                    'opening_balance'   => $opening_balance,
                    'amount'            => $amount,
                    'total_increase'    => $total_amount_increase,
                    'used_amount'       => $total_used_amount,
                    'remain'            => $remain,
                    'note'              => 'CREATE_BY_PROCESS',
                ));
            }

            $count++;

        }

        return array(
            'success' => true,
            'count' => $count
        );

    }

    public static function processAnnualLeaveIncrease($salaryPeriodId, $userid = null){

        $sqlSalaryPeriod = " SELECT * FROM `tblsalaryperiods` WHERE `salaryperiodid`=$salaryPeriodId ";
        $salaryPeriod = BaseService::first($sqlSalaryPeriod);

        $from_date = isset($salaryPeriod['fromdate']) ? $salaryPeriod['fromdate'] : '';
        $to_date = isset($salaryPeriod['todate']) ? $salaryPeriod['todate'] : '';

        if(empty($from_date)){
            return array('success' => false, 'message' => 'Tháng tính lương chưa ược khởi tạo!');
        }

        $year = date("Y", strtotime($from_date));
        $month = date("m", strtotime($from_date));

        $previous_month = Num($month) == 1 ? 12 : Num($month) - 1;
        $previous_year = Num($month) == 1 ? Num($year) - 1 : $year;
        $previous_last_day = getLastDayOfMonth($previous_month, $previous_year);

        $sqlAnnualIncrease = "
            SELECT * FROM tbl_annual_increase WHERE month='$month' AND year='$year'
        ";

        $sqlUserList = "
            SELECT userid, realname, joindate, probationstart 
            FROM `tblusers` 
            WHERE (`terminatedate`='' OR `terminatedate`='0000-00-00' OR `terminatedate` >= '$from_date') 
            AND userid <> 'admin'
        ";

        if(!empty($userid)){
            $sqlAnnualIncrease .= " AND user_id='$userid' ";
            $sqlUserList .= " AND userid='$userid' ";
        }

        $arrAnnualIncrease = BaseService::pluck($sqlAnnualIncrease, 'id', 'user_id');
        $listUser = BaseService::getList($sqlUserList);

        foreach ($listUser as $key => $user){
            $user_id = $user['userid'];
            $probationstart = $user['probationstart'];

            if($probationstart == '' || $probationstart == '0000-00-00'){
                return array('success' => false, 'message' => 'Nhân viên '.$user_id.' chưa được cập nhật thông tin ngày vào làm!');
            }
        }

        $count = 0;
        foreach ($listUser as $key => $user){
            $user_id = $user['userid'];
            $probationstart = $user['probationstart'];

            $probation_day = date('d', strtotime($probationstart));
            $is_join_in_month = AttendanceService::checkJoinInMonth($probationstart, $from_date);
            $is_join_before = strtotime($probationstart) <= strtotime($previous_year.'-'.$previous_month.'-'.$previous_last_day);
            $id = isset($arrAnnualIncrease[$user_id]) ? $arrAnnualIncrease[$user_id] : null;



            $annual_increase = 0;
            /**
             * Nếu vào trong tháng và ngày join <= 15 thì có 1 ngày phép năm của tháng đó
             */
            if(
                (Num($probation_day) <= 15 && $is_join_in_month) ||
                $is_join_before
            ){
                $annual_increase = 1;
            }
//            pr(array(
//                'id'                => $id,
//                'user_id'           => $user_id,
//                'month'             => $month,
//                'year'              => $year,
//                'previous_month'    => $previous_month,
//                'previous_year'     => $previous_year,
//                'previous_last_day' => $previous_last_day,
//                'is_join_before'    => $is_join_before ? '1' : '0',
//                'annual_increase'   => $annual_increase,
//                'sql'               => $sqlAnnualIncrease,
//                'arrAnnualIncrease' => $arrAnnualIncrease,
//            ));

            if($id){
                DBService::table('tbl_annual_increase')->update($id, array(
                    'annual_increase'   => $annual_increase,
                ));
            }else{
                DBService::table('tbl_annual_increase')->insert(array(
                    'user_id'           => $user_id,
                    'month'             => $month,
                    'year'              => $year,
                    'annual_increase'   => $annual_increase,
                ));
            }


            $count++;

        }

        return array(
            'success' => true,
            'count' => $count,
        );

    }

    public static function excel_date($serial, $date_format){

        // Excel/Lotus 123 have a bug with 29-02-1900. 1900 is not a
        // leap year, but Excel/Lotus 123 think it is...
        if (Num($serial) == 60) {
            $day = 29;
            $month = 2;
            $year = 1900;

            //return sprintf('%02d/%02d/%04d', $month, $day, $year);
            return self::_format_date($month, $day, $year, $date_format);
        }
        else if (Num($serial) < 60) {
            // Because of the 29-02-1900 bug, any serial date
            // under 60 is one off... Compensate.
            $serial++;
        }

        // Modified Julian to DMY calculation with an addition of 2415019
        $l = Num($serial) + 68569 + 2415019;
        $n = floor(( 4 * Num($l) ) / 146097);
        $l = Num($l) - floor(( 146097 * Num($n) + 3 ) / 4);
        $i = floor(( 4000 * ( Num($l) + 1 ) ) / 1461001);
        $l = Num($l) - floor(( 1461 * Num($i) ) / 4) + 31;
        $j = floor(( 80 * Num($l) ) / 2447);
        $day = Num($l) - floor(( 2447 * Num($j) ) / 80);
        $l = floor(Num($j) / 11);
        $month = Num($j) + 2 - ( 12 * Num($l) );
        $year = 100 * ( Num($n) - 49 ) + Num($i) + Num($l);
        //return sprintf('%02d/%02d/%04d', $month, $day, $year);
        return self::_format_date($month, $day, $year, $date_format);
    }

    public static function _format_date($month, $day, $year, $format){
        $separator = stripos($format, '-') > 0 ? '-' : '/';
        $arr_format = preg_split('/-|\//', $format);
        //switch key and value [0 => 'Y', 1 => 'm', 2=> 'd'] --> ['Y' => 0, 'm' => 1, 'd' => 2]
        $arr_format = array_flip($arr_format);
        //change key to lower case
        $arr_format = array_change_key_case($arr_format, CASE_LOWER);
        $arr_format['y'] = $year;
        $arr_format['m'] = $month;
        $arr_format['d'] = $day;
        $ret_val = '';
        foreach($arr_format as $key => $value){
            //Adding pad for day or month. ex; 8 --> 08
            $ret_val .= str_pad($value, 2, '0', STR_PAD_LEFT) . $separator;
        }
        //Cut last separetor
        if(strlen($ret_val) > 1)
            $ret_val = substr($ret_val, 0, strlen($ret_val) - 1);
        return $ret_val;
    }

    public static function compareDates($date1, $date2, $operator) {
        $datetime1 = new DateTime($date1);
        $datetime2 = new DateTime($date2);

        switch ($operator) {
            case '<':
                return $datetime1 < $datetime2;
            case '>':
                return $datetime1 > $datetime2;
            case '<=':
                return $datetime1 <= $datetime2;
            case '>=':
                return $datetime1 >= $datetime2;
            case '=':
                return $datetime1 == $datetime2;
            default:
                return null; // Invalid operator
        }
    }

}
?>