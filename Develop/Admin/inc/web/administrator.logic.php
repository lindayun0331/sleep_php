<?php
class administrator extends LightModule
{
  // 登录
  public function login($request)
  {
    $data = $request->all();
    if (empty($data['account']) || empty($data['password'])) {
      return json(['code' => 100, 'msg' => '请输入用户名或密码']);
    }
    $administrator = pdo_get("administrator", "*", ['account' => $data['account']]);
    if ($administrator) {
      $repassword = get_hash($data['password'], $administrator['salt']); //获取生成的密码 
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
  public function add($request) //用户添加，编辑
  {
    $data = $request->all();
    $userName = getUserName($request);
    $data['salt'] = substr(md5($data['password']), 5, 15);
    $data['password'] = get_hash($data['password'], $data['salt']);
    if (!empty($data['id'])) { //更新
      $administrator = pdo_get('administrator', '*', ['id' => $data['id']]);
      $issuccess = pdo_update('administrator', $data, ['id' => $data['id']]);
      if ($issuccess) {
        $name = '';
        if ($administrator['name'] != $data['name']) {
          $name .= '用户名由' . $administrator['name'] . '更改为' . $data['name'] . '、';
        }
        if ($administrator['account'] != $data['account']) {
          $name .= '账号由' . $administrator['account'] . '更改为' . $data['account'] . '、';
        }
        if ($administrator['password'] != $data['password']) {
          $name .= '密码信息、';
        }
        journal($userName, '编辑了用户' . $administrator['name'] . '-' . rtrim($name, "、"));
        return json(['code' => 200, 'msg' => 'success', 'data' => '编辑成功']);
      } else {
        return json(['code' => 400, 'msg' => 'error', 'data' => '编辑失败']);
      }
    } else {
      $isset = pdo_get('administrator', 'id', ['account' => $data['account']]);
      if ($isset) {
        return json(['code' => 400, 'msg' => 'error', 'data' => '新增的已存在，请更换别的账号']);
      }
      $issuccess = pdo_insert('administrator', $data);
      if ($issuccess) {
        journal($userName, '新增了用户-' . $data['name']);
        return json(['code' => 200, 'msg' => 'success', 'data' => '新增成功']);
      } else {
        return json(['code' => 400, 'msg' => 'error', 'data' => '新增失败']);
      }
    }
  }
  public function delete($request) //删除用户
  {
    $data = $request->all();
    $userName = getUserName($request);
    $name = pdo_get('administrator', 'name', ['id' => $data['id']]);
    $issuccess  = pdo_delete('administrator', ['id' => $data['id']]);
    if ($issuccess) {
      journal($userName, '删除了用户-' . $name);
      return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
    } else {
      return json(['code' => 400, 'msg' => 'error', 'data' => '操作失败']);
    }
  }
  public function list($request) //管理员查看用户列表
  {
    $data = $request->all();
    $header = $request->header();
    
    $user = [];
    // 查找用户名
    $type = pdo_get('administrator', 'type', ['token' => $header['token']]);
    if ($type == 1) {
      $newlist = pdo_getall('administrator', 'id');
      $list = pdo_getall('administrator', '*', ["ORDER" => ["id" => "ASC"], 'LIMIT' => [($data['page'] - 1) * $data['size'], $data['size']]]);
    } else {
      $newlist = pdo_getall('administrator', 'id', ['type' => 2]);
      $list = pdo_getall('administrator', '*', ['type' => 2, "ORDER" => ["id" => "ASC"], 'LIMIT' => [($data['page'] - 1) * $data['size'], $data['size']]]);
    }
    if ($newlist) {
      return json(['code' => 200, 'msg' => 'success', 'data' => ['list' => $list, 'total' => count($newlist)]]);
    } else {
      return json(['code' => 400, 'msg' => 'error', 'data' => '无数据']);
    }
  }
  // public function changePassword($request) //暂不使用
  // {
  //   $data = $request->all();
  //   $userName = getUserName($request);
  //   $userinfo = pdo_get("user", "*", ['id' => $userinfo['id']]);
  //   $repassword = get_hash($userinfo['password'], $userinfo['salt']);
  //   if ($repassword === $userinfo['password']) {
  //     $data['salt'] = substr(md5($data['password']), 5, 15);
  //     $data['password'] = get_hash($data['password'], $data['salt']);
  //   }
  //   $issuccess = pdo_update('user', $data, ['id' => $userinfo['id']]);
  //   return json($issuccess);
  // }
  public function outLogin($request) //退出登录
  {
    $data = $request->all();
    $header = $request->header();
    pdo_update('administrator', ['loginTime' => '1735660800'], ['token' => $header['token']]);
  }
}
