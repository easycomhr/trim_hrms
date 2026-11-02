<?php

#[\AllowDynamicProperties]
class DBService {
    private $mysqli;
    private $table;

    public function __construct($table) {
        global $db;
        $this->table = $table;
        $this->mysqli = $db; // Sử dụng biến toàn cục $db (giả định là kết nối mysqli)
    }

    public static function table($table) {
        return new self($table);
    }

    public function insert($data) {
        $columns = implode(", ", array_keys($data));

        // Tạo chuỗi placeholders cho prepared statement
        $placeholders = str_repeat('?,', count($data) - 1) . '?';

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";

        // Tạo bản sao của câu SQL với giá trị thực để debug
        $debug_sql = $sql;
        $params = array_values($data);

        // Thay thế placeholders bằng giá trị thực để debug
        foreach ($params as $param) {
            // Xử lý đúng với chuỗi và số
            if (is_string($param)) {
                $param = "'" . $this->mysqli->real_escape_string($param) . "'";
            } elseif (is_null($param)) {
                $param = "NULL";
            }
            // Thay thế placeholder đầu tiên bằng giá trị thực
            $pos = strpos($debug_sql, "?");
            if ($pos !== false) {
                $debug_sql = substr_replace($debug_sql, $param, $pos, 1);
            }
        }

        $stmt = $this->mysqli->prepare($sql);

        if (!$stmt) {
            // Trả về lỗi và câu SQL debug
            return [
                'success' => false,
                'debug_sql' => $debug_sql,
                'error' => $this->mysqli->error
            ];
        }

        // Tạo chuỗi types cho bind_param
        $types = str_repeat('s', count($data)); // Mặc định tất cả là string

        // Tạo mảng tham chiếu để sử dụng với bind_param
        $refs = array();
        $refs[] = &$types;

        foreach($params as $key => $value) {
            $refs[] = &$params[$key];
        }

        // Bind parameters
        call_user_func_array(array($stmt, 'bind_param'), $refs);

        // Thực thi câu lệnh
        $result = $stmt->execute();
        $stmt->close();

        return $result;

        // Trả về kết quả thực thi và câu SQL debug
//        return [
//            'success' => $result,
//            'sql' => $debug_sql
//        ];
    }

    public function update($id, $data, $id_field = null) {
        if(empty($id_field)){
            $id_field = 'id';
        }

        $set = "";
        foreach ($data as $key => $value) {
            $set .= "$key = ?, ";
        }
        $set = rtrim($set, ", ");

        $sql = "UPDATE {$this->table} SET $set WHERE $id_field = ?";

        $stmt = $this->mysqli->prepare($sql);

        if (!$stmt) {
            return false;
        }

        // Tạo chuỗi types cho bind_param
        $types = str_repeat('s', count($data) + 1); // +1 cho id

        // Tạo mảng tham chiếu để sử dụng với bind_param
        $params = array_values($data);
        $params[] = $id;
        $refs = array();
        $refs[] = &$types;

        foreach($params as $key => $value) {
            $refs[] = &$params[$key];
        }

        // Bind parameters
        call_user_func_array(array($stmt, 'bind_param'), $refs);

        // Thực thi câu lệnh
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function updateByUserId($userid, $data) {
        $set = "";
        foreach ($data as $key => $value) {
            $set .= "$key = ?, ";
        }
        $set = rtrim($set, ", ");

        $sql = "UPDATE {$this->table} SET $set WHERE userid = ?";

        $stmt = $this->mysqli->prepare($sql);

        if (!$stmt) {
            return false;
        }

        // Tạo chuỗi types cho bind_param
        $types = str_repeat('s', count($data) + 1); // +1 cho userid

        // Tạo mảng tham chiếu để sử dụng với bind_param
        $params = array_values($data);
        $params[] = $userid;
        $refs = array();
        $refs[] = &$types;

        foreach($params as $key => $value) {
            $refs[] = &$params[$key];
        }

        // Bind parameters
        call_user_func_array(array($stmt, 'bind_param'), $refs);

        // Thực thi câu lệnh
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";

        $stmt = $this->mysqli->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('s', $id);

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    public function findById($id, $field = null) {
        if(empty($field)){
            $field = 'id';
        }

        $sql = "SELECT * FROM {$this->table} WHERE $field = ?";

        $stmt = $this->mysqli->prepare($sql);

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('s', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data;
    }

    public function findByParams($params = []) {
        // Kiểm tra nếu params rỗng thì trả về null
        if (empty($params)) {
            return null;
        }

        // Khởi tạo điều kiện WHERE
        $conditions = [];
        foreach ($params as $field => $value) {
            $conditions[] = "$field = ?";
        }

        // Ghép các điều kiện bằng từ khóa AND
        $whereClause = implode(' AND ', $conditions);

        // Tạo câu truy vấn SQL
        $sql = "SELECT * FROM {$this->table} WHERE $whereClause LIMIT 1";

        $stmt = $this->mysqli->prepare($sql);

        if (!$stmt) {
            return null;
        }

        // Tạo chuỗi types cho bind_param
        $types = str_repeat('s', count($params));

        // Tạo mảng tham chiếu để sử dụng với bind_param
        $values = array_values($params);
        $refs = array();
        $refs[] = &$types;

        foreach($values as $key => $value) {
            $refs[] = &$values[$key];
        }

        // Bind parameters
        call_user_func_array(array($stmt, 'bind_param'), $refs);

        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        $stmt->close();

        return $data;
    }
}
?>