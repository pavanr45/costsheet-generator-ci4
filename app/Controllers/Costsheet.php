<?php

namespace App\Controllers;

use App\Models\CostsheetModel;

class Costsheet extends BaseController
{
    public function index()
    {
        return view('costsheet_form');
    }

    public function save()
    {
        $model = new CostsheetModel();

        $data = $this->request->getPost();

        $id = $model->insert($data);

        return redirect()->to("costsheet/pdf/$id");
    }

    public function pdf($id)
{
    $model = new \App\Models\CostsheetModel();
    $data['record'] = $model->find($id);

    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml(view('costsheet_pdf', $data));
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("costsheet.pdf", ["Attachment" => false]);
}

}
