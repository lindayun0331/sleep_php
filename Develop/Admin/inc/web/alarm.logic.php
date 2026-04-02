<?php
class alarm extends LightModule
{
  public function list($request) // 查看所有  status   1 名称搜索  2 全部  
  {
    $data = $request->all();
    if ($data['search']['device_id']) {
      $search['device_id[~]'] = $data['search']['device_id'];
    }
    if ($data['search']['bedCode']) {
      $search['bedCode[~]'] = $data['search']['bedCode'];
    }
    $search['ORDER'] = ["start_time" => "DESC"];
    $all = pdo_getall('alarm', 'id', $search);
    $search['LIMIT'] = [($data['page'] - 1) * $data['size'], $data['size']];
    $list = pdo_getall('alarm', '*', $search);

    if ($list) {
      foreach ($list as &$value) {
          $value['start_time'] = date("Y-m-d H:i:s", $value['start_time']);
      }
      unset($value);
      return json(['code' => 200, 'msg' => 'success', 'data' => ['total' => count($all), 'list' => $list]]);
    } else {
      return json(['code' => 400, 'msg' => 'error', 'data' => '无数据']);
    }
  }
  public function delete($request) // 清空报警记录 
  {
    $data = $request->all();
    pdo_delete('alarm');
    return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
  }
}
