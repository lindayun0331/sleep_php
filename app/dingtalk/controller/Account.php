<?php
namespace app\dingtalk\controller;

use app\library\DingTalk;

use Duang\Http\Request;
// use Duang\Config;
class Account
{
    public function login(Request $request)
    {
        return view('login/login', ['corpId' => 'ding3cc7e1506e204cb7ee0f45d8e4f7c288']);
    }

    public function loginin(Request $request)
    {
        $_REQ = $request->post();
        if(empty($_REQ['code'])){
            return json(['code' => 001, 'msg' => 'err参数缺失']);
        }
        $dingtalk = DingTalk::getuserinfo(['code'=>$_REQ['code']]);
        $userInfo = DingTalk::get(['userid'=>$dingtalk['userid']]);
        $dingtalkuser =pdo_get("dingtalk_user", "*",['userid'=>$userInfo['userid']]);
        if(empty($dingtalkuser)){
            $dingtalkid = pdo_insert('dingtalk_user', ['userid'=>$userInfo['userid'],'name'=>$userInfo['name'],'dept_id'=>empty($userInfo['dept_id'])?1:$userInfo['dept_id']]);
            return json(['code' => 003, 'msg' => '未正确绑定系统用户','id'=> $dingtalkid]);
        }else{
            $user =$dingtalkuser;
        }
        $innerUser = pdo_get('gaolu_member', '*',['duid'=>$dingtalkuser['uid']]);
        if(!empty($user)&&!empty($innerUser)){
            $session = $request->session();
            $user['dingtalk'] = $dingtalk;
            unset($user['salt']);
            unset($user['password']);
            $user = json_encode($user);
            $session->set('userinfo', $user);    
            return json(['code' => 002, 'msg' => 'ok']);
        }else{
            return json(['code' => 003, 'msg' => 'err参数错误或未正确绑定系统用户','id'=> $dingtalkuser['uid']]);
        }
    }

    //渲染注册页面
    public function register(Request $request)
    {
        $dingtalkid = $request->get('id');
        $user = pdo_get('dingtalk_user','*',['uid'=>$dingtalkid]);
        return view('login/register',['user'=>$user]);
    }
    //获取注册信息
    public function registerInfo(Request $request)
    {
        $dingtalkid = $request->all('id');
        $user = pdo_get('dingtalk_user','*',['uid'=>$dingtalkid]);
        $department =pdo_getall('gaolu_department','*');
        return json(['code' => 200, 'msg' => 'success','data'=>['user'=>$user,'department'=>$department]]);
    }
    //注册提交数据
    public function registin(Request $request)
    {
        $data = $request->all();
        if(empty($data['departmentId'])||empty($data['duid'])||empty($data['name'])){
            return json(['code' => 001, 'msg' => 'err参数缺失']);
        }
        $data['isAdmin'] = 3;
        $uid = pdo_insert('gaolu_member', $data);
        $user =pdo_get("dingtalk_user", "*",['uid'=>$data['duid']]);
        if(!empty($user)){
            $session = $request->session();
            $user['dingtalk'] = $data['duid'];
            unset($user['salt']);
            unset($user['password']);
            $user = json_encode($user);
            $session->set('userinfo', $user);    
            return json(['code' => 002, 'msg' => 'ok']);
        }else{
            return json(['code' => 003, 'msg' => '不存在该用户']);
        }
    }

}
