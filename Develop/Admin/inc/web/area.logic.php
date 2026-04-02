<?php
class area extends LightModule
{
    public function add($request) // 新增 编辑
    {
        $data = $request->all();
        $userName = getUserName($request);

        if ($data['id']) {
            $issuccess = pdo_update('area', $data, ['id' => $data['id']]);
            $title = '编辑了区域-';
        } else {
            $issuccess = pdo_insert('area', $data);
            $title = '新增了区域-';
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
        $search['ORDER'] = ["level" => "ASC", "id" => "DESC"];
        $all = pdo_getall('area', 'id', $search);
        $search['LIMIT'] = [($data['page'] - 1) * $data['size'], $data['size']];
        $list = pdo_getall('area', '*', $search);
        $all = pdo_getall('area', '*');
        if ($list) {
            foreach ($list as $key => $value) {
                if ($value['level'] == 1) {
                    $list[$key]['areaName'] = '';
                } else {
                    foreach ($all as $allValue) {
                        if ($value['fid'] == $allValue['id']) {
                            $list[$key]['areaName'] = $allValue['name'];
                        }
                    }
                }
            }
        }
        $levelOne = [];
        foreach ($all as $one) {
            if ($one['level'] == '1') {
                $levelOne[] = $one;
            }
        }

        return json(['code' => 200, 'msg' => 'success', 'data' => ['list' => $list, 'total' => count($all), 'levelOne' => $levelOne]]);
    }

    public function delete($request) // 删除区域
    {
        $data = $request->all();
        $userName = getUserName($request);

        // 查找区域名称
        $area = pdo_get('area', ['name', 'level'], ['id' => $data['id']]);
        if ($area['level'] == '1') {
            $secondarea = pdo_get('area', 'id', ['fid' => $data['id']]);
            if ($secondarea) {
                return json(['code' => 400, 'msg' => 'error', 'data' => '该区域下有房间,请先删除房间']);
            }
        } else {
            // 查找是否有设备绑定了该区域
            $device = pdo_get('devices', 'id', ['area_id' => $data['id']]);
            if ($device) {
                return json(['code' => 400, 'msg' => 'error', 'data' => '该房间下有设备绑定,请先解除绑定']);
            }
        }
        $issuccess  = pdo_delete('area', ['id' => $data['id']]);
        if ($issuccess) {
            journal($userName, '删除了区域-' . $area['name']);
            return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
        } else {
            return json(['code' => 400, 'msg' => 'error', 'data' => '操作失败']);
        }
    }
    // 查找区域，级联结构
    public function get_area($request)
    {
        $data = $request->all();
        $levelOne = pdo_getall('area', '*', ['level' => 1]);
        $levelTwo = pdo_getall('area', '*', ['level' => 2]);
        $list = []; //级联数据
        foreach ($levelOne as $onevalue) {
            $item['label'] = $onevalue['name'];
            $item['value'] = $onevalue['id'];
            $item['children'] = [];
            foreach ($levelTwo as $twovalue) {
                if ($onevalue['id'] == $twovalue['fid']) {
                    $twoitem['label'] = $twovalue['name'];
                    $twoitem['value'] = $twovalue['id'];
                    $item['children'][] = $twoitem;
                }
            }
            $list[] = $item;
        }
        // var_dump($list);
        return json(['code' => 200, 'msg' => 'success', 'data' => $list]);
    }
}
