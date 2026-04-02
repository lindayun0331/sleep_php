   <?php
    class time extends LightModule
    {
        public function get_current_time($request) // 查看人员信息
        {
            $data = $request->all();
            return time();
        }
    }
