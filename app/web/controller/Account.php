<?php

namespace app\web\controller;

use app\library\sessionCache;
use Duang\Http\Request;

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
        if (empty($_REQ['account']) || empty($_REQ['password'])) {
            return json(['code' => 100, 'msg' => '请输入用户名或密码']);
        }
        $administrator = pdo_get("administrator", "*", ['account' => $_REQ['account']]);
        if ($administrator) {
            $repassword = get_hash($_REQ['password'], $administrator['salt']); //获取生成的密码 
            if ($administrator['password'] === $repassword) { //验证是否和库里的密码一致      
                $administrator['token'] = enDuangToken($administrator);  //生成token用于三方请求和http浏览器访问使用
                unset($administrator['salt']);
                unset($administrator['password']);
                $administrator['expires'] = date('Y/m/d H:i:s', (time() + 86400));
                journal($administrator['name'], '登录了系统');
                pdo_update('administrator', ['loginTime' => time(), 'token' => $administrator['token']], ['id' => $administrator['id']]);
                return json(['code' => 200, 'msg' => 'success', 'data' => $administrator]);
            } else {
                return json(['code' => 300, 'msg' => '用户名或密码错误', 'data' => '用户名或密码错误']);
            }
        } else {
            return json(['code' => 001, 'msg' => '不存在该用户']);
        }
    }

    //重置Token
    public function refreshToken(Request $request)
    {
        $data = [
            'accessToken' => "eyJhbGciOiJIUzUxMiJ9.newAdmin",
            'refreshToken' => "eyJhbGciOiJIUzUxMiJ9.newAdminRefresh",
            'expires' => date('Y/m/d H:i:s', (time() + 14400))
        ];
        return json(['code' => 200, 'success' => true, 'data' => $data]);
    }

    // 退出
    public function logout(Request $request)
    {
        $header = $request->header();
        pdo_update('administrator', ['loginTime' => '1735660800'], ['token' => $header['token']]);
    }
}
