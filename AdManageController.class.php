<?php
namespace Admin\Controller;
use Admin\Model\AdManageModel;
class AdManageController extends CommonController {
   	protected function _initialize(){
   	    parent::_initialize();
   	    $this->breadcrumb1='广告管理';
   	    $this->breadcrumb2='二维码管理';
   	}
    public function index(){
        ob_end_clean();
        $model=new AdManageModel();
        $this->breadcrumb2='二维码管理';
        $filter=I('get.');
        $search=array();
        if(isset($filter['name'])){
            $search['name']=$filter['name'];
        }

        if(isset($filter['status']) && $filter['status'] != -1){
            $search['status']=$filter['status'];
            $this->get_status=$search['status'];
        }else {
            $this->get_status=-1;
        }
//
//
        $data=$model->show_ads_page($search);

        $this->assign('list',$data['list']);// 赋值数据集
        $this->assign('page',$data['page']);// 赋值分页输
        $this->display();
    }
    public function golist(){
        ob_end_clean();
        $model=new AdManageModel();
        $this->breadcrumb1='活动管理';
        $this->breadcrumb2='活动支出管理';
        $data=$model->show_golist_page();

        $this->assign('list',$data['list']);// 赋值数据集
        $this->assign('page',$data['page']);// 赋值分页输
        $this->display();
    }

    public function iplist(){
        ob_end_clean();
        $model=new AdManageModel();
        $this->breadcrumb1='黑名单管理';
        $this->breadcrumb2='ip黑名单列表';
        $data=$model->show_iplist_page();

        $this->assign('list',$data['list']);// 赋值数据集
        $this->assign('page',$data['page']);// 赋值分页输
        $this->display();
    }
    public function hblist(){

        ob_end_clean();
        $model=new AdManageModel();
        $this->breadcrumb2='活动海报列表';
        $state = I('get.state',-1);
        $filter=I('get.');
        $search=array();
        if($state >= 0)
        {
            $search['state'] = intval($state);
        }
        if(isset($filter['name'])){
            $search['name']=$filter['name'];
        }
//
//
        $data=$model->show_hblist_page($search);

        $this->assign('list',$data['list']);// 赋值数据集
        $this->assign('page',$data['page']);// 赋值分页输
        $this->assign('b0',$data['ncou']);// 赋值分页输
        $this->assign('b02',$data['n2cou']);// 赋值分页输
        $this->assign('b1',$data['gcou']);// 赋值分页输
        $this->assign('b2',$data['ttcou']);// 赋值分页输
        $this->assign('b3',$data['ttcou3']);// 赋值分页
        $this->state = $state;
        $this->assign('aa',$data['allcount']);// 赋值分页输
        $this->display();
    }



    function toggle_ads_max()
    {
        ob_end_clean();
        $goods_id = I('post.gid',0);
        $ads_max = I('post.adsmax',0,'intval');

        $res = M('ad_list')->where( array('id' => $goods_id) )->save( array('ads_max' => $ads_max) );
        echo json_encode( array('code' => 1) );
        die();
    }
    function toggle_ads_adsgcount()
    {
        ob_end_clean();
        $goods_id = I('post.gid',0);
        $adsgcount = I('post.adsgcount',0,'intval');

        $res = M('ad_list')->where( array('id' => $goods_id) )->save( array('adsg_count' => $adsgcount) );
        echo json_encode( array('code' => 1) );
        die();
    }
    function toggle_statues_show()
    {
        ob_end_clean();

        $goods_id = I('post.gid',0);
        $goods_info =M('ad_list')->where( array('id' => $goods_id) )->find();

        if($goods_info['status'] ==0||$goods_info['status'] == 2){
            $status = 1;
        }else{
            $status =2;
        }

        $res = M('ad_list')->where( array('id' => $goods_id) )->save( array('status' => $status) );
        echo json_encode( array('code' =>  $status ) );
        die();
    }
    function add(){

    $this->breadcrumb2='二维码广告';
    $model=new AdManageModel();
    if(IS_POST){
        ob_end_clean();
        $data=I('post.');

        $return=$model->add_ads($data);
//			echo stripslashes(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        $this->osc_alert($return);

    }

    $this->action=U('AdManage/add');
    $this->crumbs='新增';
    $this->display('edit');
}
    function addip(){

        $this->breadcrumb2='新增IP黑名单管理';
        $model=new AdManageModel();
        if(IS_POST){
            ob_end_clean();
            $data=I('post.');

            $return=$model->add_ip($data);
//			echo stripslashes(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

            $this->osc_alert($return);

        }

        $this->action=U('AdManage/addip');
        $this->crumbs='新增';
        $this->display('ipedit');
    }
    function edit(){
        ob_end_clean();

        $model=new AdManageModel();

        if(IS_POST){

            $data=I('post.');
//            echo stripslashes(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
//            die();
//
//            if($data['status']==1) {
//                $data['status'] = 2;
//            }



            $return=$model->edit_ads($data);

            $this->osc_alert($return);
        }

        $goods = M('ad_list')->where( array('id' => I('id')) )->find();

        $this->goods=$goods;
        $this->crumbs='编辑';
        $this->action=U('AdManage/edit');
        $this->display('edit');
    }

    function del(){
        $model=new AdManageModel();
        $return=$model->del_ads(I('get.id'));
        $this->osc_alert($return);
    }
    function sendmsg(){

        $this->display();
    }
    function toggle_sendmsg(){
        ob_end_clean();

        $openid = I('post.openid');
        $s_msg = I('post.s_msg');
         if(!empty($openid)&&!empty($s_msg)){
             $result2=$this->notify_weixin_tmptxt($openid,$s_msg);
             if($result2['errcode']==0){
                 $status=1;
             }else{
                 $status=0;
             }

         }else{
             $status=0;
         }



        echo json_encode( array('code' =>  $status ) );
        die();

    }


    public function sendMsgs(){
        $ids=$_POST['id'];
        $sendmsg=$_POST['sendmsg'];
        $p=$_POST['p'];
        if(empty($ids)){
            if(empty($p)){
                $url=U('AdManage/hblist',array("state"=>2));
            }else{
                $url=U('AdManage/hblist',array("state"=>2,"p"=>$p));
            }
            $return = array(
                'status'=>'fail',
                'message'=>'没有选择通知用户！',
                'jump'=>$url
            );
        }else {
            if(empty($sendmsg)){
                if(empty($p)){
                    $url=U('AdManage/hblist',array("state"=>2));
                }else{
                    $url=U('AdManage/hblist',array("state"=>2,"p"=>$p));
                }
                $return = array(
                    'status'=>'fail',
                    'message'=>'填写内容！',
                    'jump'=>$url
                );
            }else {
                foreach($ids as $key => $id) {
//                    usleep(10);
                    $mediaid=M('mediaid')->where( array('id' => $id) )->find();
                    $mediaid['isgocount']=$mediaid['isgocount']+1;
                    $result2=$this->notify_weixin_tmptxt($mediaid['m_openid'],$sendmsg);
                    if($result2['errcode']==0){
                        M('mediaid') ->save( $mediaid);
                    }
                }
                if(empty($p)){
                    $url=U('AdManage/hblist',array("state"=>2));
                }else{
                    $url=U('AdManage/hblist',array("state"=>2,"p"=>$p));
                }
                $return = array(
                    'status'=>'success',
                    'message'=>'推送成功！',
                    'jump'=>$url
                );

            }

        }

        $this->osc_alert($return);
    }

    public function notify_weixin_tmptxt($to_openid,$msg)
    {

        $appid_info 	=  M('config')->where( array('name' => 'APPID') )->find();
        $appsecret_info =  M('config')->where( array('name' => 'APPSECRET') )->find();
        $mchid_info =  M('config')->where( array('name' => 'MCHID') )->find();

        $weixin_config = array();
        $weixin_config['appid'] = $appid_info['value'];
        $weixin_config['appscert'] = $appsecret_info['value'];
        $weixin_config['mchid'] = $mchid_info['value'];

        $jssdk = new \Lib\Weixin\Jssdk( $weixin_config['appid'], $weixin_config['appscert']);

        $re_access_token = $jssdk->getAccessToken();

        $txt ='{
			"touser":"'.$to_openid.'",
			"msgtype":"text",
			"text":{
				"content":"'.$msg.'"
			}
		}';

        $url ='https://api.weixin.qq.com/cgi-bin/message/custom/send?access_token='.$re_access_token;
        $result = sendhttps_post($url,$txt);

        $result2=json_decode($result,true);

        return $result2['errcode'];


    }

}