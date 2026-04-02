<?php
namespace app\duang\controller;

use Duang\Http\Request;
// use Duang\Config;
class Index
{
    public function index(Request $request)
    {
        // global $_REQ;//声明使用全局变量,该全局变量在app类中进行了相应赋值，之后需要考虑常驻内存是否需要对全局变量进行置空
        // var_dump($_REQ);//声明后直接使用全局变量进行操作
        // return response('hello word');
        //使用某类库前需要先声明该类库use Duang\Config;
        // $aa = get_declared_classes();//列出所有已经正常加载的类库
        //var_dump(Config::ceshi());使用已经实例化的类中的方法这里使用ceshi()
        return response('sadfasdfas');
    }

    public function view(Request $request)
    {

        $name = $request->get('name');
        $session = $request->session();
        $session->set('name', $name);
        // return response('hello ' . $session->get('name'));
        return view('index/view', ['name' => $session->get('name')]);
    }

    public function json(Request $request)
    {
        return json(['code' => 0, 'msg' => 'ok']);
    }

    public function file(Request $request)
    {
        $file = $request->file('upload');
        if ($file && $file->isValid()) {
            $file->move(public_path().'/files/myfile.'.$file->getUploadExtension());
            return json(['code' => 0, 'msg' => 'upload success']);
        }
        return json(['code' => 1, 'msg' => 'file not found']);
    }
    
}
