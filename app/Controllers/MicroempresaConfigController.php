<?php

namespace App\Controllers;

use App\Models\MicroempresaModel;

class MicroempresaConfigController extends BaseController
{
    private function requireOwner()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');
        if (session()->get('role_name') !== 'microempresa_P') {
            return redirect()->to('/login')->with('error','No autorizado.');
        }
        return null;
    }

    public function index()
    {
        if ($r = $this->requireOwner()) return $r;

        $microId = session()->get('microempresa_id');
        $empresa = (new MicroempresaModel())->find($microId);

        // horario default si está vacío
        if (empty($empresa['horario'])) {
            $empresa['horario'] = json_encode($this->defaultHorario());
        }

        return view('microempresa/config', [
            'empresa' => $empresa,
            'title' => 'Configuración de Microempresa'
        ]);
    }

    public function update()
    {
        if ($r = $this->requireOwner()) return $r;

        $microId = session()->get('microempresa_id');
        $m = new MicroempresaModel();

        $empresa = $m->find($microId);

        //  manejo de logo
        $file = $this->request->getFile('logo');
        $logoName = $empresa['logo'] ?? null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/logos', $newName);
            $logoName = $newName;
        }

        //  horario desde form (armamos JSON)
        $horario = [
            'lun' => $this->dayFromPost('lun'),
            'mar' => $this->dayFromPost('mar'),
            'mie' => $this->dayFromPost('mie'),
            'jue' => $this->dayFromPost('jue'),
            'vie' => $this->dayFromPost('vie'),
            'sab' => $this->dayFromPost('sab'),
            'dom' => $this->dayFromPost('dom'),
        ];

        $m->update($microId, [
            'nombre' => trim((string)$this->request->getPost('nombre')),
            'nit' => trim((string)$this->request->getPost('nit')),
            'direccion' => trim((string)$this->request->getPost('direccion')),
            'telefono' => trim((string)$this->request->getPost('telefono')),

            'moneda' => trim((string)$this->request->getPost('moneda')),
            'impuesto_nombre' => trim((string)$this->request->getPost('impuesto_nombre')),
            'impuesto_porcentaje' => (float)$this->request->getPost('impuesto_porcentaje'),

            'logo' => $logoName,
            'horario' => json_encode($horario),
        ]);

        return redirect()->to('/microempresa/config')->with('msg','Configuración actualizada');
    }

    private function dayFromPost(string $key): array
    {
        return [
            'active' => $this->request->getPost($key.'_active') ? 1 : 0,
            'open' => $this->request->getPost($key.'_open') ?? '08:00',
            'close' => $this->request->getPost($key.'_close') ?? '18:00',
        ];
    }

    private function defaultHorario(): array
    {
        $d = fn() => ['active'=>1,'open'=>'08:00','close'=>'18:00'];
        $c = fn() => ['active'=>0,'open'=>'00:00','close'=>'00:00'];

        return [
            'lun'=>$d(),'mar'=>$d(),'mie'=>$d(),'jue'=>$d(),'vie'=>$d(),
            'sab'=>$d(),'dom'=>$c(),
        ];
    }
}
