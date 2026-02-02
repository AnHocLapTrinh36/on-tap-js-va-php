<?php 
header('content-type:application/json');
require_once __DIR__."/model/postModel.php";
require_once __DIR__."/config.php";
$postModel= new postModel($conn);
$action=$_GET['action'];
switch($action)
{
    case "layToanBoBaiViet":
        $data=$postModel->getAll();
        echo json_encode(['status'=>"success","data"=>$data]);
        break;
    case "detail":
        $id=$_GET['id'];
        $postModel->view($id);
        echo json_encode(['status'=>"success"]);
        break;
    case "like":
        $id=$_GET['id'];
        $postModel->like($id);
        echo json_encode(['status'=>'success']);
        break;
    case "getPostPagination":
        $index=$_GET['viTri'];
        $data=$postModel->getPostsPagination($index);
        echo json_encode(['status'=>'success',"data"=>$data]);
        break;
    case "layBaiVietTheoDanhMuc":
        $data;
        if(empty($_GET['categories_id']))
            $data=$postModel->lay6BaiVietMoiNhat();
        else
       { $categories_id=$_GET['categories_id'];
        $data=$postModel->layBaiVietTheoDanhMuc($categories_id);}
        echo json_encode(['status'=>"success","data"=>$data]);
        break;
    default:
        echo json_encode(['status'=>"action error","message"=>"action khong dung"]);
}
?>