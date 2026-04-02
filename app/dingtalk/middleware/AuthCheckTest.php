<?php
/**
 * This file is part of Duang framework.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    Lulu<moralbodhi@gmail.com>
 * @copyright N+ LAB<TIMESCENTER>
 * @link      http://cloud.timescenter.ncn/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */

namespace app\dingtalk\middleware;

use Duang\MiddlewareInterface;
use Duang\Http\Response;
use Duang\Http\Request;

class AuthCheckTest implements MiddlewareInterface
{
    //新增登陆使用token进行验证逻辑，注意给第三方应用提供该逻辑即先通过打开应用获取到token然后再请求我们对应接口获取想要的信息比如用户信息，群组信息，公司信息等
    public function process(Request $request, callable $next) : Response
    {
        $session = $request->session();
        $exception = [//需要例外的路由列表
            '/dingtalk/account',
            '/dingtalk/loginin',
            '/dingtalk/register',
            '/dingtalk/registerInfo',
            '/dingtalk/registin'
        ];
        
        if (!$session->get('userinfo')&& !in_array($request->path(),$exception)) {
            $DuangToken = $request->get('DuangToken');
            if(!empty($DuangToken)){
                $calluser = deDuangToken($DuangToken);
                if((time()-$calluser[2])>86400){//设定token过期时间
                    return redirect('/dingtalk/account');//跳转登陆页面
                }
                $user =pdo_get("user", "*",['uid'=>$calluser[1]]);
                if(md5($user['salt'].$user['uid'].$user['password'])==$calluser[0]){
                    return $next($request);
                }else{
                    return redirect('/dingtalk/account');//跳转登陆页面
                }
            }else{
                return redirect('/dingtalk/account');//跳转登陆页面
            }
            
        }
        return $next($request);
    }
}