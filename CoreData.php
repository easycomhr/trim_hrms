<?php
    #[\AllowDynamicProperties]
    class CoreData
    {

        /*public static function getJobList($pluck = false, $field_value = 'id', $field_key = 'name'){

            $sql = " SELECT * FROM `".TABLE_JOB."` ";

            if(!$pluck){
                return BaseService::getList($sql);
            }

            return BaseService::pluck($sql, $field_key, $field_value);

        }*/

        public static function getListYear(){

            $current_year = date('Y');
            $years = array(
                array('id' => Num($current_year) - 2, 'name' => Num($current_year) - 2),
                array('id' => Num($current_year) - 1, 'name' => Num($current_year) - 1),
                array('id' => Num($current_year) - 0, 'name' => Num($current_year) - 0),
            );

            return $years;

        }

    }
?>