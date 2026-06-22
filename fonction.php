<?php
function dbconnect(){
    static $connect=null;
    if($connect===null){
        $connect=mysqli_connect('localhost','root','','employees');
        if(!$connect){
            die('erreur de connexion a la base de donnees :' .mysqli_connect_error());
        }
        mysqli_set_charset($connect,'utf8mb4');
    }
    return $connect;
}
function get_departments(){
    $sql="select * from departments";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function get_manager($dept_no){
    $sql="select departments.dept_name ,departments.dept_no ,titles.emp_no ,titles.title , employees.first_name,employees.last_name from dept_manager join titles on titles.emp_no=dept_manager.emp_no join departments on departments.dept_no=dept_manager.dept_no  join employees on employees.emp_no=titles.emp_no  where dept_manager.dept_no='$dept_no'and title='Manager' and titles.from_date<='2026-06-10' and titles.to_date >='2026-06-10'   ;";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function get_employee_depart_POSITION($depart , $position){
    $sql="select year(birth_date),first_name, last_name,dept_name,employees.emp_no from employees join dept_emp on employees.emp_no=dept_emp.emp_no join departments on dept_emp.dept_no=departments.dept_no where departments.dept_name='$depart' limit $position , 20 ";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function get_employee_depart($depart ){
    $sql="select year(birth_date),first_name, last_name,dept_name,employees.emp_no from employees join dept_emp on employees.emp_no=dept_emp.emp_no join departments on dept_emp.dept_no=departments.dept_no where departments.dept_name='$depart'  ";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function get_one_employee($num){
    $sql="select first_name,last_name,emp_no,year(birth_date),gender,hire_date from employees where emp_no='$num'";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function get_salary($num){
    $sql="select salary,salaries.from_date,salaries.to_date,title  from salaries join titles on titles.emp_no=salaries.emp_no where salaries.emp_no='$num' ";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function get_nombre_emp($depart){
    $sql="select count(first_name) as nombre from employees join dept_emp on employees.emp_no=dept_emp.emp_no join departments on dept_emp.dept_no=departments.dept_no where departments.dept_name='$depart'";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function get_long($num){
    $sql="select max( datediff(to_date,from_date) ),title from titles where titles.emp_no='$num' ";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function count_employee_depart($depart){
    $sql = "SELECT COUNT(*) as total 
            FROM employees 
            JOIN dept_emp ON employees.emp_no = dept_emp.emp_no 
            JOIN departments ON dept_emp.dept_no = departments.dept_no 
            WHERE departments.dept_name = '$depart'";
    
    $news_req = mysqli_query(dbconnect(), $sql);
    $result = mysqli_fetch_assoc($news_req);
    mysqli_free_result($news_req);
    return $result['total'];
}
function get_nombre_salaire(){
    $sql="select titles.title as emploi,count(first_name) as nombre, avg(salary) as salaire from salaries join employees on employees.emp_no=salaries.emp_no join titles on employees.emp_no=titles.emp_no group by titles.title";
    $news_req=mysqli_query(dbconnect(),$sql);
    $result=array();
    while($news=mysqli_fetch_assoc($news_req)){
        $result[]=$news;
    }
    mysqli_free_result($news_req);
    return $result;
}
function get_depart_actuel($num){
    $sql="
    SELECT dept_emp.dept_no, dept_name, from_date
    FROM dept_emp
    JOIN departments
        ON departments.dept_no = dept_emp.dept_no
    WHERE emp_no='$num'
    ORDER BY from_date DESC
    LIMIT 1
    ";

    $req=mysqli_query(dbconnect(),$sql);

    return mysqli_fetch_assoc($req);
}
function add_new_depart($num,$new,$date){

    $sql="
    INSERT INTO dept_emp
    (emp_no,dept_no,from_date)
    VALUES
    ('$num','$new','$date')
    ";

    mysqli_query(dbconnect(),$sql);
}
?>
