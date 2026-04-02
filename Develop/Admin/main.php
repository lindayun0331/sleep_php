<?php
class LightModule
{
  /******
   * 定义全局变量
   * 并在构造函数中初始化全局变量
   * ***** */
  private $userInfo;
  function __construct($request, $logic, $block, $action)
  {
    //构造方法直接再这里定义全局变量之类的十分好使 所有类里面使用$this->变量名称就可以直接使用了
    $this->userInfo = json_decode($request->session()->get('userinfo'), true);
    // $this->userInfo = pdo_get('user','*',['id'=>38]);
  }
  public  function getUserinfo()
  {
    return  json_decode($this->userInfo, true);
  }

  /**
   * 操作成功返回的数据
   * @param   $condition  条件
   */
  public  function getCondition($condition)
  {
    $conditions = [];
    if (is_array($condition) && count($condition) == 0) {
      return false;
    }

    foreach ($condition['search'] as $key => $value) {
      if (empty($value) && $value != 0) {
        unset($condition['search'][$key]);
      }
      if (is_array($value) && isset($value['type']) && $value['type'] === 'timeStmp') {
        $condition['search'][$key . '[>]'] = $value['start'];
        $condition['search'][$key . '[<]'] = $value['end'];
        unset($condition['search'][$key]);
      }
    }
    $conditions['search'] = [];
    $conditions['count'] = [];
    $conditions['search']["LIMIT"] = [($condition['current'] - 1) * $condition['pageSize'], $condition['pageSize']];
    if (count($condition['search']) > 0) {
      foreach ($condition['search'] as $k => $v) {
        $newK = $k . '[~]';
        $condition['search'][$newK] = $v;
        unset($condition['search'][$k]);
      }
      $conditions['count'] = $condition['search'];
      $conditions['search'] = array_merge($conditions['search'], $condition['search']);
    } else {
      unset($conditions['count']);
    }
    return $conditions;
  }

  /**
   * 操作成功返回的数据
   * @param  $table    表名
   * @param  $fild   查询字段
   * @param  $conditions   整合条件
   */
  public  function getAll($table, $fild, $conditions)
  {
    $result = [];
    if (is_array($conditions)) {
      $result['list'] = pdo_getall($table, $fild, $conditions['search']);
      $result['total'] = pdo_count($table, isset($conditions['count']) ? $conditions['count'] : '');
    } else {
      $result['list'] = pdo_getall($table, $fild);
      $result['total'] = pdo_count($table);
    }
    return  $result;
  }

  /**
   * 操作成功返回的数据
   * @param  $msg    提示信息
   * @param  $data   返回数据
   * @param  $totalCount   返回数据条数
   */
  protected function success($msg = '成功', $data = null, $totalCount = null)
  {
    if ($totalCount) {
      return json(['code' => 200, 'msg' => $msg, 'totalCount' => $totalCount, 'data' => $data]);
    } else {
      return json(['code' => 200, 'msg' => $msg,  'data' => $data]);
    }
  }

  /**
   * 操作失败返回的数据
   * @param  $msg    提示信息
   * @param  $data   返回数据
   */
  protected function error($msg = '失败', $data = null)
  {
    return json(['code' => 400, 'msg' => $msg, 'data' => $data]);
  }
}
