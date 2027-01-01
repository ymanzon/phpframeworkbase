<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inmueble;
use Illuminate\Http\Request;

class InmueblesController extends Controller
{
    /**
     * API pública de inmuebles disponibles, con filtros opcionales
     * combinables por query string (los usa el widget de InterIACore):
     *
     *   operacion=venta|renta   -> campo tipo (Venta/Renta)
     *   precio_max=3000000      -> precio <=
     *   precio_min=1000000      -> precio >=
     *   recamaras=3             -> numero_cuartos >=
     *   banos=2                 -> numero_banos >=
     *   tipo=casa|departamento|terreno|local
     *                           -> no hay campo de tipo de inmueble;
     *                              se busca la palabra en nombre/descripcion
     *   colonia=Temozon         -> texto en direccion/nombre
     *   zona=norte|sur|oriente|poniente|centro
     *                           -> no hay campo zona; se busca por palabras
     *                              y colonias conocidas de Mérida en
     *                              direccion/nombre/descripcion
     *   ciudad=Merida           -> campo ciudad
     *
     * Valores inválidos se ignoran (nunca 500). Sin filtros devuelve
     * los disponibles, como antes. Cada inmueble trae `url` absoluta
     * a su ficha pública y `fotos` como URLs absolutas.
     */
    public function index(Request $request)
    {
        try {
            $query = Inmueble::disponible();

            $operacion = strtolower(trim((string) $request->query('operacion', '')));
            if (in_array($operacion, ['venta', 'renta'], true)) {
                $query->where('tipo', ucfirst($operacion));
            }

            if (is_numeric($request->query('precio_max'))) {
                $query->where('precio', '<=', (float) $request->query('precio_max'));
            }
            if (is_numeric($request->query('precio_min'))) {
                $query->where('precio', '>=', (float) $request->query('precio_min'));
            }
            if (is_numeric($request->query('recamaras'))) {
                $query->where('numero_cuartos', '>=', (int) $request->query('recamaras'));
            }
            if (is_numeric($request->query('banos'))) {
                $query->where('numero_banos', '>=', (float) $request->query('banos'));
            }

            $ciudad = trim((string) $request->query('ciudad', ''));
            if ($ciudad !== '') {
                $query->where('ciudad', 'like', '%' . $ciudad . '%');
            }

            $tipoInmueble = strtolower(trim((string) $request->query('tipo', '')));
            if (in_array($tipoInmueble, ['casa', 'departamento', 'terreno', 'local'], true)) {
                $query->where(function ($q) use ($tipoInmueble) {
                    $q->where('nombre', 'like', '%' . $tipoInmueble . '%')
                        ->orWhere('descripcion', 'like', '%' . $tipoInmueble . '%');
                });
            }

            $colonia = trim((string) $request->query('colonia', ''));
            if ($colonia !== '') {
                $query->where(function ($q) use ($colonia) {
                    $q->where('direccion', 'like', '%' . $colonia . '%')
                        ->orWhere('nombre', 'like', '%' . $colonia . '%');
                });
            }

            $zona = strtolower(trim((string) $request->query('zona', '')));
            $palabrasZona = $this->palabrasDeZona($zona);
            if (!empty($palabrasZona)) {
                $query->where(function ($q) use ($palabrasZona) {
                    foreach ($palabrasZona as $palabra) {
                        $q->orWhere('direccion', 'like', '%' . $palabra . '%')
                            ->orWhere('nombre', 'like', '%' . $palabra . '%')
                            ->orWhere('descripcion', 'like', '%' . $palabra . '%');
                    }
                });
            }

            $inmuebles = $query->get()->map(fn ($inmueble) => $this->presentar($inmueble));

            return response()->json([
                'success' => true,
                'data' => $inmuebles,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Error fetching inmuebles: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $inmueble = Inmueble::disponible()->findOrFail($id);
            return response()->json(['success' => true, 'data' => $this->presentar($inmueble)], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Inmueble not found: ' . $e->getMessage()], 404);
        }
    }

    /** Agrega url absoluta de la ficha y fotos como URLs absolutas. */
    private function presentar(Inmueble $inmueble): array
    {
        $datos = $inmueble->toArray();
        $datos['url'] = route('inmuebles.detail', $inmueble->id);
        $datos['fotos'] = array_map(function ($foto) {
            $foto = (string) $foto;
            if (preg_match('#^https?://#i', $foto)) {
                return $foto;
            }
            return asset('storage/' . ltrim($foto, '/'));
        }, $inmueble->fotos ?? []);

        return $datos;
    }

    /**
     * Palabras para buscar una zona de Mérida en texto libre.
     * Incluye la zona y colonias/fracionamientos conocidos de cada rumbo.
     */
    private function palabrasDeZona(string $zona): array
    {
        return match ($zona) {
            'norte' => ['norte', 'temozón', 'temozon', 'cholul', 'altabrisa', 'montebello', 'campestre', 'dzityá', 'dzitya', 'conkal', 'sodzil', 'villas la hacienda'],
            'sur' => ['sur', 'san josé tecoh', 'san jose tecoh', 'san antonio xluch', 'serapio rendón', 'serapio rendon', 'san luis sur', 'dzununcán', 'dzununcan'],
            'oriente' => ['oriente', 'kanasín', 'kanasin', 'vergel', 'pacabtún', 'pacabtun', 'fidel velázquez', 'fidel velazquez', 'los reyes', 'san camilo'],
            'poniente' => ['poniente', 'caucel', 'francisco de montejo', 'pensiones', 'residencial pensiones', 'juan pablo', 'mulsay', 'nora quintana'],
            'centro' => ['centro', 'santa lucía', 'santa lucia', 'santiago', 'san juan', 'santa ana', 'san cristóbal', 'san cristobal'],
            default => [],
        };
    }
}
