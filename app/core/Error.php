<?php

namespace App\Core;

class Error extends Controller
{
    public function fileNotFound()
    {
        http_response_code(404);
        $data['title'] = 'Halaman Tidak Ditemukan - CleanLuxe';
        
        if ($this->isAuth()) {
            $this->dashboard('error/404', $data);
        } else {
            $this->guest('error/404', $data);
        }
    }
}
