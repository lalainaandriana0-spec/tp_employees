<?php
function dbconnect(){
    static $connect = null;
    if($connect === null){
        $connect = mysqli_connect('localhost', 'root', '', 'employees');
        if(!$connect){
            die('Erreur de connexion : ' . mysqli_connect_error());
        }
        mysqli_set_charset($connect, 'utf8mb4');
    }
    return $connect;
}

function get_departments(){
    $sql = "SELECT d.dept_no, d.dept_name, e.first_name, e.last_name
            FROM departments d
            JOIN dept_manager dm ON d.dept_no = dm.dept_no
            JOIN employees e ON dm.emp_no = e.emp_no
            WHERE dm.to_date = '9999-01-01'";
    $result = mysqli_query(dbconnect(), $sql);
    $valiny = array();
    while($row = mysqli_fetch_assoc($result)){
        $valiny[] = $row;
    }
    mysqli_free_result($result);
    return $valiny;
}
?>