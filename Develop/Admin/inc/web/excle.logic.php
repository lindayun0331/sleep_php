<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet; //读excel
use PhpOffice\PhpSpreadsheet\Writer\Xlsx; //写excel
class excle extends LightModule
{
  public function outexcel($request) //统计所有的每日电量
  {
    $data = $request->all();
    $equip = pdo_getall('equip', '*');
    if (!isset($data['id'])) {
      return json(['code' => 403, 'msg' => 'success', 'data' => '缺少区域参数']);
    }
    $excel = uniqid();
    $path = develop_path('Admin') . "/style/excel/";
    $putPath = $path . $excel . '/';
    if (!is_dir($putPath)) {
      mkdir($putPath, 0777, true);
    }
    // 定义每一列的内容
    $column = ['time' => 'A', 'quantity' => 'B'];
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    //设置列宽
    $sheet->getColumnDimension('A')->setWidth(30);
    $sheet->getColumnDimension('B')->setWidth(20);
    $sheet->getColumnDimension('C')->setWidth(30);
    $sheet->getColumnDimension('D')->setWidth(20);
    // 定义一个标题
    $sheet->mergeCells("A1:D1");
    $sheet->setCellValue('A1', '智慧照明设备信息及维保记录');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(17);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
    $sheet->getRowDimension('1')->setRowHeight(30);
    // 定义每一列第一行
    //构建数据
    $listabc = ['A', 'C'];
    $total_e = 0;
    // foreach ($endList as $key => $value) {
    //   $value['time'] = date($mark, ($value['time'] / 1000)) . $timeTitle;
    //   $total_e += $value['quantity'];
    //   foreach ($listabc as $k => $v) {
    //     if ($v == 'A') {
    //       $sheet->setCellValue($v . ($key + 3), $value['time']);
    //       $sheet->mergeCells($v . ($key + 3) . ':B' . ($key + 3));
    //       $sheet->getStyle('A' . ($key + 3))->getFont()->setSize(12);
    //       $sheet->getStyle('A' . ($key + 3))->getAlignment()->setHorizontal('right');
    //     } else if ($v == 'C') {
    //       $sheet->setCellValue($v . ($key + 3), $value['quantity']);
    //       $sheet->mergeCells($v . ($key + 3) . ':D' . ($key + 3));
    //       $sheet->getStyle('C' . ($key + 3))->getFont()->setSize(12);
    //       $sheet->getStyle('C' . ($key + 3))->getAlignment()->setHorizontal('right');
    //     }
    //   }
    // }
    // $num = count($endList) + 3;
    // $sheet->mergeCells('A2:B2');
    // $sheet->mergeCells('C2:D2');
    // $sheet->mergeCells('A' . $num . ':B' . $num);
    // $sheet->mergeCells('C' . $num . ':D' . $num);
    // $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(15);
    // $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
    // $sheet->getStyle('C2')->getFont()->setBold(true)->setSize(15);
    // $sheet->getStyle('C2')->getAlignment()->setHorizontal('center');
    // $sheet->getStyle('A' . $num)->getFont()->setBold(true)->setSize(15);
    // $sheet->getStyle('A' . $num)->getAlignment()->setHorizontal('center');
    // $sheet->getStyle('C' . $num)->getFont()->setBold(true)->setSize(15);
    // $sheet->getStyle('C' . $num)->getAlignment()->setHorizontal('center');
    // $sheet->setCellValue('A' . $num, '总电量');
    // $sheet->setCellValue('C' . $num, $total_e . '(kw)');
    // $sheet->setCellValue('A2', '时间');
    // $sheet->setCellValue('C2', 'KW/月');
    $writer = new Xlsx($spreadsheet);
    $file_path = $putPath . $excel . '.xlsx';
    // 保存文件到 public 下
    $writer->save($file_path);
    // 下载文件
    $filename = 'http://192.168.5.117:8787/develop/Admin/excel/' . $excel . '/' . $excel . '.xlsx';
    if (!empty($filename)) {
      return json(['code' => 200, 'msg' => 'success', 'data' => $filename]);
    } else {
      return json(['code' => 400, 'msg' => 'success', 'data' => '导出失败']);
    }
  }
}
