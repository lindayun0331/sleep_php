<?php
class upload extends LightModule
{
  public function picture($request) //上传图片
  {
    $file = $request->file();
    $fileret = [];
    $ip = pdo_get('system', 'ip', ['id' => 1]);
    foreach ($file as $key => $value) {
      
      if ($value && $value->isValid()) {
        $path = develop_path('Admin') . "/style/attr/";
        if (!is_dir($path)) {
          mkdir($path, 0777, true);
        }
        $filename = get_hash($key . time(), $key) . '.' . $value->getUploadExtension();
        $value->move($path . '/' . $filename);
        $fileret = [
          'name' => $filename,
          'url' => $ip . '/develop/Admin/attr/' . $filename,
        ];
      }
    }
    if (!empty($fileret)) {
      return json(['code' => 200, 'msg' => 'error', 'data' => $fileret]);
    } else {
      return json(['code' => 400, 'msg' => 'error', 'data' => '上传失败']);
    }
  }
}
