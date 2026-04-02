<?php
namespace app\duang\controller;

use Duang\Http\Request;
// use Duang\Config;
class Upload
{
    public function upload(Request $request)
    {
        $file = $request->file();
        $DuangToken = $request->get('DuangToken');
        $url = [];
        foreach ($file as $key => $value) {
            if ($value && $value->isValid()) {
                $filename = get_hash($key.time(),$key).'.'.$value->getUploadExtension();
                $value->move(public_path().'/files/'.$filename);
                $url[]['url'] = 'http://'.$request->getLocalIp().':'.$request->getLocalPort().'/duang/getimg?img='.urlencode($filename);
            }
        }
        return json(['errno' => 0, 'data' => $url]);
        
    }
    public function getimg(Request $request)
    {
        $file = $request->get('img');
        return response()->file(public_path() . '/files/'.$file);
    }
}
