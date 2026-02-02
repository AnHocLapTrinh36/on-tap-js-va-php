<?php
class postModel{
    private $conn;
    public function __construct($connection)
    {
        $this->conn=$connection;
    }
    public function xoaDauTiengViet($str)
    {
        $unicode=[
            'a'=>'á|à|ạ|ả|ã|â|ấ|ầ|ậ|ẫ|ẩ|ă|ắ|ằ|ặ|ẵ|ẳ',
            'e'=>'é|è|ẹ|ẽ|ẻ|ê|ế|ề|ệ|ễ|ể',
            'i'=>'ì|í|ị|ỉ|ĩ',
            'o'=>'ó|ò|ọ,õ|ỏ|ô|ố|ồ|ộ|ỗ|ổ|ơ|ớ|ờ|ợ|ỡ|ở',
            'u'=>'ú|ù|ụ|ũ|ủ|ư|ứ|ử|ữ|ừ|ự',
            'y'=>'ý|ỳ|ỵ|ỹ|ỷ',
            'd'=>'đ'
        ];
        foreach($unicode as $nonUnicode=>$uni)
        {
            $str=preg_replace("/($uni)/i",$nonUnicode,$str);
        }
        return $str;
    }
    public function insert($demo,$title,$content,$image,$category_id)
    {
        $slug="";
        $s=trim($title);
        for($i=0;$i<strlen($s);$i++)
        {
            if($s[$i]==' ')
                $slug.='-';
            else
                $slug.=$s[$i];
        }
        $slug=$this->xoaDauTiengViet($slug);
      
        $stmt=$this->conn->prepare("insert into posts (demo,title,content,images,slug,category_id)values(?,?,?,?,?,?)");
        $stmt->bind_param("sssssi",$demo,$title,$content,$image,$slug,$category_id);
        return $stmt->execute();
    }
    public function update($id,$demo,$title,$content,$image,$category_id)
    {
            $slug="";
        $s=trim($title);
        for($i=0;$i<strlen($s);$i++)
        {
            if($s[$i]==' ')
                $slug.='-';
            else
                $slug.=$s[$i];
        }
        $slug=$this->xoaDauTiengViet($slug);
        $stmt=$this->conn->prepare("update posts set  demo=?, title=?, content=?, images=?,slug=?, category_id=? where id=?");
       $stmt->bind_param("sssssii",$demo,$title,$content,$image,$slug,$category_id,$id);
        return $stmt->execute();
    }
    public function delete($id)
    {
        $stmt=$this->conn->prepare("delete from posts where id =?");
        $stmt->bind_param("i",$id);
        return $stmt->execute();
    }
    public function getAll()
    {
        $result= $this->conn->query("select posts.*,categories.name as category_name from posts 
                                    join categories on posts.category_id=categories.id
                                    order by created_at desc"); 
        $data=[];
        while($row=$result->fetch_assoc())
        {
            $data[]=$row;
        }
        return $data;
    }
    public function getById($id)
    {
        $stmt=$this->conn->prepare("select posts.*,categories.name as category_name
                                    from posts join categories on posts.category_id=categories.id
                                    where posts.id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $result=$stmt->get_result();
        return $result->fetch_assoc(); 
    }
    public function getGioiThieu()
    {
        $result=$this->conn->query("select * from gioithieu");
        return $result->fetch_assoc();
    }
    public function getPostsByCategory($category_id)
    {
        $category_id=(int)$category_id;
        $stmt=$this->conn->prepare("select * from posts where category_id = ? order by rand() limit 3");
        $stmt->bind_param("i",$category_id);
        $stmt->execute();
        $data=[];
        $result=$stmt->get_result();
        while($row=$result->fetch_assoc())
        {
            $data[]=$row;
        }
        return $data;
    }
    public function view($id)
    {
        $view=rand(1,10);
        $stmt=$this->conn->prepare("update posts set vievv = vievv + ? where id =?");
        $stmt->bind_param("ii",$view,$id);
        return $stmt->execute();
    }
    public function like($id)
    {
        $stmt=$this->conn->prepare("update posts set lyke = lyke + 1 where id = ?");
        $stmt->bind_param("i",$id);
        return $stmt->execute();
    }
    public function soLuongHangDuLieu()
    {
        $sql="select count(*) as soLuong from posts";
        $result=$this->conn->query($sql);
        return $result->fetch_assoc();
    }
    public function getPostsPagination($viTri)
    {
        $offset=($viTri-1)*6;
        $stmt=$this->conn->prepare("select * from posts order by created_at limit 6 offset ?");
        $stmt->bind_param("i",$offset);
        $stmt->execute();
        $result=$stmt->get_result();
        $data=[];
        while($row=$result->fetch_assoc())
        {
            $data[]=$row;
        }
        return $data;
    }
    public function lay6BaiVietMoiNhat()
    {
        $result=$this->conn->query("select * from posts order by created_at limit 6 ");
        $data=[];
        while($row=$result->fetch_assoc())
        {
            $data[]=$row;
        }
        return $data;
    }
    public function layBaiVietTheoDanhMuc($categories_id)
    {
   
       $result=$this->conn->query("select * from posts where category_id in ($categories_id)");     
        $data=[];
        while($row=$result->fetch_assoc())
        {
            $data[]=$row;
        }
        return $data;
    }
}