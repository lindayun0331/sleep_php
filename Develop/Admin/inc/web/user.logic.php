<?php
class user extends LightModule
{
    public function add($request) // 新增 编辑
    {
        $data = $request->all();
        $userName = getUserName($request);
        $data['case'] = json_encode($data['case']);
        // 通过年龄得到出生年,默认一月一日
        $data['birthday'] = date('Y-m-d', strtotime('-' . $data['birthday'] . ' years'));
        if ($data['id']) {
            $issuccess = pdo_update('user', $data, ['id' => $data['id']]);
            $title = '编辑了人员-';
        } else {
            $issuccess = pdo_insert('user', $data);
            $title = '新增了人员-';
        }
        if ($issuccess) {
            journal($userName, $title . $data['name']);
            return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
        } else {
            return json(['code' => 400, 'msg' => 'error', 'data' => '无改动']);
        }
    }
    public function list($request) // 分页查看
    {
        $data = $request->all();
        if ($data['search']['name']) {
            $search['name[~]'] = $data['search']['name'];
        }
        if ($data['search']['bedCode']) {
            $search['bedCode[~]'] = $data['search']['bedCode'];
        }
        $search['ORDER'] = ["id" => "DESC"];
        $all = pdo_getall('user', 'id', $search);
        $search['LIMIT'] = [($data['page'] - 1) * $data['size'], $data['size']];
        // 如果有搜索条件则添v加到查询条件

        $list = pdo_getall('user', '*', $search);
        if ($list) {
            $caseList = ['心脏病', '高血压', '糖尿病', '癫痫'];
            // 循环出生日，得到年龄
            foreach ($list as $key => $value) {
                if ($value['birthday']) {
                    $list[$key]['birthday'] = date('Y') - date('Y', strtotime($value['birthday']));
                } else {
                    $list[$key]['birthday'] = '';
                }
                // 处理case字段
                if ($value['case']) {
                    $list[$key]['case'] = json_decode($value['case'], true);
                    // 将case中的数字转换为对应的疾病名称
                    foreach ($list[$key]['case'] as $caseKey => $caseValue) {
                        if (is_numeric($caseValue) && isset($caseList[$caseValue])) {
                            $list[$key]['caseList'][$caseKey] = $caseList[$caseValue];
                        }
                    }
                } else {
                    $list[$key]['case'] = [];
                }
            }
        }
        return json(['code' => 200, 'msg' => 'success', 'data' => ['list' => $list, 'total' => count($all)]]);
    }
    public function otherList($request)
    {
        $data = $request->all();
        $search['ORDER'] = ["id" => "DESC"];
        $search['bedCode'] = null;
        $list = pdo_getall('user', ['name', 'phone_number'], $search);
        return json(['code' => 200, 'msg' => 'success', 'data' => $list]);
    }
    public function delete($request) // 删除人员
    {
        $data = $request->all();
        $userName = getUserName($request);
        // 查找人员名称
        $name = pdo_get('user', 'name', ['id' => $data['id']]);
        $issuccess  = pdo_delete('user', ['id' => $data['id']]);
        if ($issuccess) {
            journal($userName, '删除了人员-' . $name);
            return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
        } else {
            return json(['code' => 400, 'msg' => 'error', 'data' => '操作失败']);
        }
    }

    public function getInformation($request) // 查看人员信息
    {
        $data = $request->all();
        $information = pdo_get('user', '*', ['id' => $data['id']]);
        return json(['code' => 200, 'msg' => 'success', 'data' => $information]);
    }
}
