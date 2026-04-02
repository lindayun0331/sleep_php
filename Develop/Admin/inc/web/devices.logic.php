<?php
class devices extends LightModule
{
    // 检验设备和人员是否匹配
    public function check($request) // 检验设备是否绑定
    {
        $data = $request->all();
        $phone_number = pdo_get('devices', 'phone_number', ['device_id' => $data['device_id']]);
        if ($phone_number) {
            if ($phone_number == $data['phone_number']) {
                return json(['code' => 200, 'msg' => 'success', 'data' => '验证成功']);
            }
        }
        return json(['code' => 400, 'msg' => 'error', 'data' => '设备信息不匹配']);
    }
    public function getVitalSigns($request) // 查看生命体征数据
    {
        $data = $request->all();
        $devices = pdo_get('devices', '*', ['phone_number' => $data['phone_number']]);
        if ($devices) {
            $name = pdo_get('user', 'name', ['phone_number' => $data['phone_number']]);
            $devices['personName'] = '未分配';
            if ($name) {
                $devices['personName'] = $name;
            }
            $devices['last_online_time'] = date('Y-m-d H:i:s', $devices['last_online_time']);
            if ($devices['breath_data']) {
                $devices['breath_data'] = json_decode($devices['breath_data'], true);
                // 得到最大和最小的数据
                $devices['max_breath_rate'] = max($devices['breath_data']);
                $devices['min_breath_rate'] = min($devices['breath_data']);
                $devices['breath_data'] =  array_reverse($devices['breath_data']);
            }
            if ($devices['breath_times']) {
                $devices['breath_times'] =  array_reverse(json_decode($devices['breath_times'], true));
            }
            if ($devices['heart_data']) {
                // 得到最大和最小的数据
                $devices['heart_data'] = json_decode($devices['heart_data'], true);
                $devices['max_heart_rate'] = max($devices['heart_data']);
                $devices['min_heart_rate'] = min($devices['heart_data']);
                $devices['heart_data'] =  array_reverse($devices['heart_data']);
            }
            if ($devices['heart_times']) {
                $devices['heart_times'] =  array_reverse(json_decode($devices['heart_times'], true));
            }
        }
        return json(['code' => 200, 'msg' => 'success', 'data' => $devices]);
    }
    public function add($request) // 新增 编辑
    {
        $data = $request->all();
        $userName = getUserName($request);
        $data['area_id'] = $data['area_id'][1];
        if ($data['id']) {
            $issuccess = pdo_update('devices', $data, ['id' => $data['id']]);
            $title = '编辑了睡眠灯设备-';
        } else {
            // 检查设备编号是否已存在
            $existingDevice = pdo_get('devices', 'device_id', ['device_id' => $data['device_id']]);
            if ($existingDevice) {
                return json(['code' => 400, 'msg' => 'error', 'data' => '设备编号已存在']);
            }
            $existingDevice = pdo_get('devices', 'bedCode', ['bedCode' => $data['bedCode']]);
            if ($existingDevice) {
                return json(['code' => 400, 'msg' => 'error', 'data' => '该床号已关联其他设备']);
            }
            $issuccess = pdo_insert('devices', $data);
            $title = '新增了睡眠灯设备-';
        }
        if ($issuccess) {
            journal($userName, $title . $data['device_id']);
            return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
        } else {
            return json(['code' => 400, 'msg' => 'error', 'data' => '操作失败']);
        }
    }
    public function list($request) // 分页查看
    {
        $data = $request->all();

        if ($data['search']['device_id']) {
            $search['device_id[~]'] = $data['search']['device_id'];
        }
        if ($data['search']['bedCode']) {
            $search['bedCode[~]'] = $data['search']['bedCode'];
        }
        if ($data['search']['area_id']) {
            $search['area_id'] = $data['search']['area_id'];
        }
        // 不支持手机号查询，但是如果值是1就是查询未分配的
        if ($data['search']['phone_number']) {
            $search['phone_number'] = null;
        }
        $search['ORDER'] = ["bedCode" => "ASC"];
        $all = pdo_getall('devices', 'id', $search);
        $search['LIMIT'] = [($data['page'] - 1) * $data['size'], $data['size']];
        $list = pdo_getall('devices', '*', $search);
        if ($list) {
            $user = pdo_getall('user', ['name', 'phone_number']);
            foreach ($list as $key => $value) {
                // 查找1级区域
                $one = pdo_get('area', 'id', ['fid' => $value['area_id']]);
                if ($one) {
                    $value['area_id'] = [$one, $value['area_id']];
                } else {
                    $value['area_id'] = [];
                }
                $list[$key]['personName'] = '未分配';
                if ($user) {
                    foreach ($user as $item) {
                        if ($value['phone_number'] == $item['phone_number']) {
                            $list[$key]['personName'] = $item['name'];
                        }
                    }
                }
                $list[$key]['last_online_time'] = date('Y-m-d H:i:s', $value['last_online_time']);
                if ($value['breath_data']) {
                    $list[$key]['breath_data'] =  array_reverse(json_decode($value['breath_data'], true));
                }
                if ($value['breath_times']) {
                    $list[$key]['breath_times'] =  array_reverse(json_decode($value['breath_times'], true));
                }
                if ($value['heart_data']) {
                    $list[$key]['heart_data'] =  array_reverse(json_decode($value['heart_data'], true));
                }
                if ($value['heart_times']) {
                    $list[$key]['heart_times'] =  array_reverse(json_decode($value['heart_times'], true));
                }
            }
            // 筛选名字一样的
            if ($data['search']['personName']) {
                $list = array_filter($list, function ($item) use ($data) {
                    return $item['personName'] == $data['search']['personName'];
                });
            }
        }

        return json(['code' => 200, 'msg' => 'success', 'data' => ['list' => $list, 'total' => count($all)]]);
    }
    public function delete($request) // 删除睡眠灯设备
    {
        $data = $request->all();
        $userName = getUserName($request);
        // 查找卡号
        $device_id = pdo_get('devices', 'device_id', ['id' => $data['id']]);
        $issuccess  = pdo_delete('devices', ['id' => $data['id']]);
        if ($issuccess) {
            journal($userName, '删除睡眠灯设备-编号' . $device_id);
            return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
        } else {
            return json(['code' => 400, 'msg' => 'error', 'data' => '操作失败']);
        }
    }
    public function bind($request) // 绑定用户
    {
        $data = $request->all();
        $userName = getUserName($request);
        // 查找用户名
        $user = pdo_get('user', ['name', 'device_id', 'phone_number'], ['phone_number' => $data['phone_number']]);
        if ($user['device_id']) {
            return json(['code' => 400, 'msg' => 'error', 'data' => '该人员已经绑定了其他床位!']);
        }
        $issuccess = pdo_update('devices', $data, ['device_id' => $data['device_id']]);
        if ($issuccess) {
            $bedCode = pdo_get('devices', 'bedCode', ['device_id' => $data['device_id']]);
            $issuccess = pdo_update('user', ['device_id' => $data['device_id'], 'bedCode' => $bedCode], ['phone_number' => $data['phone_number']]);
            journal($userName, '睡眠灯-床号' . $bedCode . '-绑定了用户-' . $user['name']);
            return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
        } else {
            return json(['code' => 400, 'msg' => 'error', 'data' => '操作失败']);
        }
    }
    public function unbind($request) // 解绑用户
    {
        $data = $request->all();
        $userName = getUserName($request);
        // 查找用户名
        $name = pdo_get('user', 'name', ['phone_number' => $data['phone_number']]);
        $bedCode = pdo_get('devices', 'bedCode', ['device_id' => $data['device_id']]);
        $issuccess = pdo_update('devices', ['phone_number' => null], ['device_id' => $data['device_id']]);
        if ($issuccess) {
            pdo_update('user', ['bedCode' => null, 'device_id' => null], ['phone_number' => $data['phone_number']]);
            journal($userName, '睡眠灯-床号' . $bedCode . '-解绑了用户-' . $name);
            return json(['code' => 200, 'msg' => 'success', 'data' => '操作成功']);
        } else {
            return json(['code' => 400, 'msg' => 'error', 'data' => '操作失败']);
        }
    }
}
