<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Petunjuk penggunaan modul penyusutan aset (halaman statis).
 */
class Panduan extends Asset_baru_Controller
{
    public function index()
    {
        $this->render('asset_baru/view_panduan', array(), 'Panduan Pengisian Aset');
    }
}
