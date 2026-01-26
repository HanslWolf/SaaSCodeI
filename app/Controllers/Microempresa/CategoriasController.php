<?php

namespace App\Controllers\Microempresa;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;

class CategoriasController extends BaseController
{
    private function ensurePropietario()
    {
        if (!session()->get('user_id')) return redirect()->to('/login');

        if (session()->get('role_name') !== 'microempresa_P') {
            return redirect()->to('/login')->with('error', 'No autorizado.');
        }

        if (!session()->get('microempresa_id')) {
            return redirect()->to('/login')->with('error', 'Microempresa no asignada.');
        }

        return null;
    }

    public function index()
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $cats = new CategoriaModel();

        return view('microempresa/categorias/index', [
            'categorias' => $cats->where('microempresa_id', $microId)->orderBy('id','DESC')->findAll()
        ]);
    }

    public function create()
    {
        if ($r = $this->ensurePropietario()) return $r;

        return view('microempresa/categorias/create');
    }

    public function store()
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $nombre = trim((string)$this->request->getPost('nombre'));

        if ($nombre === '') {
            return redirect()->back()->withInput()->with('error', 'El nombre es obligatorio.');
        }

        $cats = new CategoriaModel();

        $existe = $cats->where('microempresa_id', $microId)->where('nombre', $nombre)->first();
        if ($existe) {
            return redirect()->back()->withInput()->with('error', 'Ya existe una categoría con ese nombre.');
        }

        $cats->insert([
            'microempresa_id' => $microId,
            'nombre' => $nombre,
            'estado' => 1,
        ]);

        return redirect()->to('/microempresa/categorias')->with('msg', 'Categoría creada');
    }

    public function edit($id)
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $cats = new CategoriaModel();

        $categoria = $cats->where('microempresa_id', $microId)->find($id);
        if (!$categoria) return redirect()->to('/microempresa/categorias')->with('error', 'Categoría no encontrada');

        return view('microempresa/categorias/edit', [
            'categoria' => $categoria
        ]);
    }

    public function update($id)
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $nombre = trim((string)$this->request->getPost('nombre'));
        $estado = (int)($this->request->getPost('estado') ?? 1);

        if ($nombre === '') {
            return redirect()->back()->withInput()->with('error', 'El nombre es obligatorio.');
        }

        $cats = new CategoriaModel();

        $categoria = $cats->where('microempresa_id', $microId)->find($id);
        if (!$categoria) return redirect()->to('/microempresa/categorias')->with('error', 'Categoría no encontrada');

        // Evitar duplicados por microempresa (ignorando el mismo id)
        $dup = $cats->where('microempresa_id', $microId)->where('nombre', $nombre)->first();
        if ($dup && (int)$dup['id'] !== (int)$id) {
            return redirect()->back()->withInput()->with('error', 'Ya existe una categoría con ese nombre.');
        }

        $cats->update($id, [
            'nombre' => $nombre,
            'estado' => ($estado === 1 ? 1 : 0),
        ]);

        return redirect()->to('/microempresa/categorias')->with('msg', 'Categoría actualizada');
    }

    public function delete($id)
    {
        if ($r = $this->ensurePropietario()) return $r;

        $microId = (int) session()->get('microempresa_id');
        $cats = new CategoriaModel();

        $categoria = $cats->where('microempresa_id', $microId)->find($id);
        if (!$categoria) return redirect()->to('/microempresa/categorias')->with('error', 'Categoría no encontrada');

        $db = db_connect();
        $db->table('productos')
            ->where('microempresa_id', $microId)
            ->where('categoria_id', (int)$id)
            ->update(['categoria_id' => null]);

        $cats->delete($id);

        return redirect()->to('/microempresa/categorias')->with('msg', 'Categoría eliminada');
    }
}
