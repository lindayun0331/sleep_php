<?php
class journal extends LightModule
{
    public function list($request) // 分页查看日志
    {
        $data = $request->all();
        if ($data['userName']) {
            $all = pdo_getall('journal', 'id', ['userName[~]' => $data['userName']]);
            $list = pdo_getall('journal', '*', ["ORDER" => ["id" => "DESC"], 'LIMIT' => [($data['page'] - 1) * $data['size'], $data['size']], 'userName[~]' => $data['userName']]);
        } else {
            $all = pdo_getall('journal', 'id');
            $list = pdo_getall('journal', '*', ["ORDER" => ["id" => "DESC"], 'LIMIT' => [($data['page'] - 1) * $data['size'], $data['size']]]);
        }

        return json(['code' => 200, 'msg' => 'success', 'data' => ['list' => $list, 'total' => count($all)]]);
    }
    public function delete($request) // 清空日志
    {
        $data = $request->all();
        $userName = getUserName($request);
        $issuccess  = pdo_delete('journal');
        if ($issuccess) {
            journal($userName, '清空了日志');        
        } 
        return json(['code' => 200, 'msg' => 'success', 'data' => '已清空']);
    }
}
