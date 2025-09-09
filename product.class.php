<?php

include_once "db.config.php";

class Product{
    public $id;
    public $name;
    public $email;
    public $address;
    public $mobile;
    public $customer_id;
    public $order_total; 
    public $paid_amount ;
    public $created_at;
    public $updated_at;

    public function __construct( $name=null,$email=null,$address=null,$mobile=null,$customer_id=null,$order_total=null,$paid_amount=null, $created_at=null,$updated_at=null)
    {
        // $this->id= $id;
        $this->name= $name;
        $this->email= $email;
        $this->address= $address;
        $this->mobile= $mobile;
        $this->customer_id= $customer_id;
        $this->order_total= $order_total; 
        $this->paid_amount= $paid_amount ;
        $this->created_at= $created_at;
        $this->updated_at= $updated_at;
    }
 
    public function save(){
        global $db;
        $save=$db->query("insert into customers (name,email, address,mobile) value
        ('$this->name','$this->email','$this->address','$this->mobile')
        ");
    }

    public static function customer(){
        global $db;
        $customer_data=$db->query("select * from customers");

        $html="<table>";
        $html.="<tr>
            <th>ID</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>ADDRESS</th>
            <th>MOBILE</th>
            <th>ACTION</th>
            </tr>";
        while($row = $customer_data->fetch_object()){
            $html.=" <tr>
            <td>{$row->id}</td>
            <td>{$row->name}</td>
            <td>{$row->email}</td>
            <td>{$row->address}</td>
            <td>{$row->mobile}</td>
            <td>
            <button><a href='customerApp.php?editId={$row->id}'>Edit</a></button>
            <button><a href='customerApp.php?delete={$row->id}'>Delete</a></button>
            </td>
            </tr>";
        }
        $html.="</table>";
        return $html;
    }

    public static function delete($id)
    {
        global $db;
        //  try and catch for searching debug
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $delete = $db->query("delete from customers where id=$id");
            if ($delete) {
                return true;
            }
        } catch (mysqli_sql_exception $e) {
            echo $e->getMessage();
        }
    }

    
    
}


?>

<!-- $customer=new Product("",name,email, address, mobile);
$save=$customer_data->save();
echo Product::customer("",A, a@gmail.com, dacca, 0174368643); -->









<!-- id , name , email , address, mobile
id, customer_id, order_total, paid_amount, created_at, updated_at -->

