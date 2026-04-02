<?php

namespace app\wechat\controller;

use Duang\Http\Request;
// use Duang\Config;
class Account
{
    public function login(Request $request)
    {
        return view('login/login');
        // return view('login/login', ['name' => 'Duang123']);
    }
    // 注册渲染页面
    public function register(Request $request)
    {
        return view('login/register');
    }
    // 登录
    public function loginin(Request $request)
    {
        $_REQ = $request->post();
        if (empty($_REQ['mobile']) || empty($_REQ['password'])) {
            return json(['code' => 001, 'msg' => 'err参数缺失']);
        }
        $hasuser = pdo_has("hx_staff", ['mobile' => $_REQ['mobile']]);
        if ($hasuser) {
            $userinfo = pdo_get("hx_staff", "*", ['mobile' => $_REQ['mobile']]);
        }
        if (!$hasuser) {
            return json(['code' => 004, 'msg' => '用户名错误']);
        }
        $repassword = get_hash($_REQ['password'], $userinfo['salt']);
        if ($repassword === $userinfo['password']) {
            $session = $request->session();
            unset($userinfo['salt']);
            unset($userinfo['password']);
            $userinfo = json_encode($userinfo);
            $session->set('userinfo', $userinfo);
            return json(['code' => 002, 'msg' => 'ok']);
        } else {
            return json(['code' => 003, 'msg' => '密码错误']);
        }
    }
    // 注册
    public function userRegister(Request $request)
    {
        $_REQ = $request->post();
        $user = pdo_get("hx_staff", "*", ['mobile' => $_REQ['mobile']]);
        if (!empty($user['mobile'])) {
            return json(['code' => 001, 'msg' => '手机号已被使用或用户名重复']);
        }
        if (empty($_REQ['password']) || empty($_REQ['mobile']) || empty($_REQ['username'])) {
            return json(['code' => 002, 'msg' => '参数设置不全']);
        }
        $userdata = [];
        $userdata['salt'] = substr(md5($_REQ['password']), 5, 15);
        $userdata['password'] = get_hash($_REQ['password'], $userdata['salt']);
        $userdata['username'] =  $_REQ['username'];
        $userdata['mobile'] =  $_REQ['mobile'];
        // $userdata['company'] =  $_REQ['company'];
        // $userdata['status'] =  0;
        // $userdata['frozen'] =  1;
        $issuccess = pdo_insert('hx_staff', $userdata);
        return json(['code' => 003, 'msg' => '注册成功']);
    }
    // 退出
    public function logout(Request $request)
    {
        $session = $request->session();
        $session->forget('userinfo');
        return view('login/login');
    }
}
