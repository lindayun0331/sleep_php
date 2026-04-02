<?php
namespace app\duang\controller;

use Duang\Http\Request;
// use Duang\Config;
class GetAuth
{
    public function login(Request $request)
    {
        $_REQ = $request->post();
        if(empty($_REQ['mobile'])||empty($_REQ['password'])){
            return json(['code' => 001, 'msg' => 'err参数缺失']);
        }
        $user =pdo_get("user", "*",['mobile'=>$_REQ['mobile']]);
        $repassword = get_hash($_REQ['password'], $user['salt']);
        if($repassword===$user['password']){
            $session = $request->session();
            $user['DuangToken'] = enDuangToken($user);//生成token用于三方请求和http浏览器访问使用
            unset($user['salt']);
            unset($user['password']);
            $user = json_encode($user);
            $session->set('userinfo', $user);               
            return json(['code' => 002, 'msg' => 'ok','user'=>$user]);
        }else{
            return json(['code' => 003, 'msg' => 'err参数错误']);
        }
    }
}
