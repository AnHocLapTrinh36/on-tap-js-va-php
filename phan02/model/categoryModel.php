<?php
class categoryModel{
    private $conn;
    public function __construct($connection)
    {
        $this->conn=$connection;
    }
    public function insert($name)
    {
        $stmt=$this->conn->prepare("insert into categories (name)values(?)");
        $stmt->bind_param("s",$name);
        return $stmt->execute();
    }
    public function update($id,$name)
    {
        $stmt=$this->conn->prepare("update categories set name=? where id=?");
        $stmt->bind_param("si",$name,$id);
        return $stmt->execute();
    }
    public function delete($id)
    {
        $stmt=$this->conn->prepare("delete from categories where id =?");
        $stmt->bind_param("i",$id);
        return $stmt->execute();
    }
    public function getAll()
    {
        $result=$this->conn->query("select * from categories");
        $data=[];
        while($row=$result->fetch_assoc())
        {
            $data[]=$row;
        }
        return $data;
    }
    public function getById($id)
    {
        $stmt=$this->conn->prepare("select * from categories where id =?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $result=$stmt->get_result();
        return $result->fetch_assoc();
    }
}