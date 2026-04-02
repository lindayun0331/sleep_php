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

use Duang\Route;


Route::any('/test', function ($request) {
    return response('test');
});
//Route::any(访问uri参数, '命名空间\类名@方法名');
//Route::any('/web/aa', 'app\web\controller\Index@index');
//此时注意因为我们自定义加载实现的逻辑原因必须命名空间和实际路径之间是匹配关系，大小写严格敏感


//web应用下路由
Route::any('/web/default', 'app\web\controller\Index@view');

//登陆
Route::any('/web/account', 'app\web\controller\Account@login');
Route::any('/web/loginin', 'app\web\controller\Account@loginin');

//退出
Route::any('/web/logout', 'app\web\controller\Account@logout');

//重置Token
Route::any('/web/refreshToken', 'app\web\controller\Account@refreshToken');

Route::any('/web/develop/{logic}/{block}/{action}','app\web\controller\Develop@index');



//dingtalk应用下路由

Route::any('/dingtalk/default', 'app\dingtalk\controller\Index@view');

// Route::any('/dingtalk/registerUser', 'app\dingtalk\controller\Account@registerUser');

Route::any('/dingtalk/registin', 'app\dingtalk\controller\Account@registin');

Route::any('/dingtalk/account', 'app\dingtalk\controller\Account@login');

Route::any('/dingtalk/loginin', 'app\dingtalk\controller\Account@loginin');

Route::any('/dingtalk/develop/{logic}/{block}/{action}','app\dingtalk\controller\Develop@index');

//duang应用下路由
Route::any('/duang/default', 'app\duang\controller\Index@view');

Route::any('/duang/getAuth', 'app\duang\controller\GetAuth@login');

Route::any('/duang/Relationship', 'app\duang\controller\Init@Relationship');

Route::any('/duang/Modules', 'app\duang\controller\Init@Modules');

Route::any('/duang/Tags', 'app\duang\controller\Init@Tags');

Route::any('/duang/upload', 'app\duang\controller\Upload@upload');

Route::any('/duang/getimg', 'app\duang\controller\Upload@getimg');

Route::any('/duang/develop/{logic}/{block}/{action}','app\duang\controller\Develop@index');

