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

namespace app\web\middleware;

use Duang\MiddlewareInterface;
use Duang\Http\Response;
use Duang\Http\Request;

class AuthCheckTest implements MiddlewareInterface
{
    //新增登陆使用token进行验证逻辑，注意给第三方应用提供该逻辑即先通过打开应用获取到token然后再请求我们对应接口获取想要的信息比如用户信息，群组信息，公司信息等
    public function process(Request $request, callable $next): Response
    {
        $session = $request->session();
        $exception = [ //需要例外的路由列表
            // '/web/account',
            // '/web/loginin',
            // '/web/refreshToken',
            '/web/develop/administrator/Admin/login',
            '/web/develop/home/Admin/show',
            '/web/develop/home/Admin/getReport',
            '/web/develop/dataApi/Admin/dataPush',
            '/web/develop/updata/Admin/picture',
            '/web/develop/dataApi/Admin/get_sleepdata',
            '/web/develop/time/Admin/get_current_time',
            '/web/develop/devices/Admin/getVitalSigns',
            '/web/develop/devices/Admin/check',
        ];
    //    var_dump($request->path());
        if (!in_array($request->path(), $exception)) {
            $header = $request->header();
            // 如果不存在token则返回错误
            if (!isset($header['token']) || empty($header['token'])) {
                return json(['code' => 401, 'msg' => 'error', 'data' => '登录状态异常，请重新登录！']);
            }
            $user = pdo_get('administrator', ['account', 'loginTime'], ['token' => $header['token']]); // 查找用户名
            if ($user) {
                if (!$user['account'] || time() - $user['loginTime'] > 43200) { //超过12小时    
                    return json(['code' => 401, 'msg' => 'error', 'data' => '登录状态异常，请重新登录！']);
                }
            } else {
                return json(['code' => 401, 'msg' => 'error', 'data' => '登录状态异常，请重新登录！']);
            }
        }
        return $next($request);
    }
}
