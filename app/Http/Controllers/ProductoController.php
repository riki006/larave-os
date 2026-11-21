<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductoController extends Controller
{
    // Mostrar todos los productos
    public function index()
    {
        $productos = Producto::with(['categoria', 'variantes'])
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('productos.index', compact('productos'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.create', compact('categorias'));
    }

    // Guardar un producto
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->reglasValidacion()
        );

        $variantes = $this->prepararVariantes($validated);

        // Mantener las columnas originales por compatibilidad.
        $this->sincronizarCamposOriginales($validated, $variantes);

        unset($validated['variantes']);

        $imagenGuardada = null;

        try {
            // Guardar imagen si fue seleccionada.
            if ($request->hasFile('imagen')) {
                $imagenGuardada = $request->file('imagen')
                    ->store('productos', 'public');

                $validated['imagen'] = $imagenGuardada;
            }

            DB::transaction(function () use ($validated, $variantes) {

                $producto = Producto::create($validated);

                // Registrar tallas, colores y existencias.
                $producto->variantes()->createMany($variantes);
            });

        } catch (\Throwable $e) {

            // Evitar dejar una imagen huérfana si falla el registro.
            if ($imagenGuardada) {
                Storage::disk('public')->delete($imagenGuardada);
            }

            throw $e;
        }

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Producto $producto)
    {
        $categorias = Categoria::orderBy('nombre')->get();

        $producto->load('variantes');

        return view('productos.edit', compact('producto', 'categorias'));
    }

    // Actualizar un producto
    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate(
            $this->reglasValidacion($producto)
        );

        $variantes = $this->prepararVariantes($validated);

        // Mantener las columnas originales por compatibilidad.
        $this->sincronizarCamposOriginales($validated, $variantes);

        unset($validated['variantes']);

        $imagenAnterior = $producto->imagen;
        $nuevaImagen = null;

        try {
            // Guardar nueva imagen si fue seleccionada.
            if ($request->hasFile('imagen')) {
                $nuevaImagen = $request->file('imagen')
                    ->store('productos', 'public');

                $validated['imagen'] = $nuevaImagen;
            }

            DB::transaction(function () use (
                $producto,
                $validated,
                $variantes
            ) {

                $producto->update($validated);

                /*
                 * Actualizar las variantes existentes y crear
                 * las nuevas sin eliminar sus identificadores.
                 *
                 * Esto será importante cuando el carrito y
                 * los pedidos empiecen a guardar variante_id.
                 */
                foreach ($variantes as $variante) {

                    $producto->variantes()->updateOrCreate(
                        [
                            'talla' => $variante['talla'],
                            'color' => $variante['color'],
                        ],
                        [
                            'existencia' => $variante['existencia'],
                        ]
                    );
                }

                /*
                 * Las combinaciones omitidas no se eliminan:
                 * se marcan con existencia cero.
                 *
                 * Así conservamos sus identificadores para
                 * futuras referencias desde carrito y pedidos.
                 */
                $combinacionesActuales = collect($variantes)
                    ->map(function ($variante) {
                        return $variante['talla'] . "\0" . $variante['color'];
                    })
                    ->all();

                foreach ($producto->variantes as $varianteExistente) {

                    $clave = $varianteExistente->talla
                        . "\0"
                        . $varianteExistente->color;

                    if (!in_array(
                        $clave,
                        $combinacionesActuales,
                        true
                    )) {
                        $varianteExistente->update([
                            'existencia' => 0,
                        ]);
                    }
                }
            });

        } catch (\Throwable $e) {

            // Eliminar imagen nueva si falla la actualización.
            if ($nuevaImagen) {
                Storage::disk('public')->delete($nuevaImagen);
            }

            throw $e;
        }

        // Eliminar la imagen anterior solo después de guardar.
        if ($nuevaImagen && $imagenAnterior) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // Eliminar un producto
    public function destroy(Producto $producto)
    {
        $imagen = $producto->imagen;

        $producto->delete();

        if ($imagen) {
            Storage::disk('public')->delete($imagen);
        }

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    /**
     * Reglas de validación para crear y editar productos.
     */
    private function reglasValidacion(?Producto $producto = null): array
    {
        $reglaCodigo = Rule::unique('productos', 'codigo');

        if ($producto) {
            $reglaCodigo->ignore($producto->id);
        }

        return [
            'codigo' => [
                'required',
                'string',
                'max:50',
                $reglaCodigo,
            ],

            'nombre' => [
                'required',
                'string',
                'max:150',
            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'categoria_id' => [
                'required',
                'exists:categorias,id',
            ],

            'precio' => [
                'required',
                'numeric',
                'min:0',
            ],

            // Campos originales del formulario.
            'talla' => [
                'required_without:variantes',
                'nullable',
                'string',
                'max:20',
            ],

            'color' => [
                'required_without:variantes',
                'nullable',
                'string',
                'max:50',
            ],

            'existencia' => [
                'required_without:variantes',
                'nullable',
                'integer',
                'min:0',
            ],

            // Nuevas combinaciones de talla, color y cantidad.
            'variantes' => [
                'sometimes',
                'required',
                'array',
                'min:1',
            ],

            'variantes.*.talla' => [
                'required',
                'string',
                'max:20',
            ],

            'variantes.*.color' => [
                'required',
                'string',
                'max:50',
            ],

            'variantes.*.existencia' => [
                'required',
                'integer',
                'min:0',
            ],

            'imagen' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'estado' => [
                'required',
                'in:activo,inactivo',
            ],
        ];
    }

    /**
     * Preparar las variantes recibidas desde el formulario.
     *
     * Si el formulario todavía utiliza talla, color y
     * existencia individuales, se crea una sola variante.
     */
    private function prepararVariantes(array $validated): array
    {
        if (!isset($validated['variantes'])) {

            return [
                [
                    'talla' => $validated['talla'],
                    'color' => $validated['color'],
                    'existencia' => (int) $validated['existencia'],
                ],
            ];
        }

        $variantes = [];

        $combinaciones = [];

        foreach ($validated['variantes'] as $variante) {

            $talla = trim($variante['talla']);
            $color = trim($variante['color']);

            if ($talla === '' || $color === '') {
                throw ValidationException::withMessages([
                    'variantes' => 'Todas las variantes deben tener talla y color.',
                ]);
            }

            // Evitar duplicados incluso con diferencias de mayúsculas.
            $clave = mb_strtolower($talla)
                . "\0"
                . mb_strtolower($color);

            if (isset($combinaciones[$clave])) {
                throw ValidationException::withMessages([
                    'variantes' => 'No puedes repetir la misma combinación de talla y color.',
                ]);
            }

            $combinaciones[$clave] = true;

            $variantes[] = [
                'talla' => $talla,
                'color' => $color,
                'existencia' => (int) $variante['existencia'],
            ];
        }

        return $variantes;
    }

    
    private function sincronizarCamposOriginales(
        array &$validated,
        array $variantes
    ): void {

        $validated['talla'] = $variantes[0]['talla'];

        $validated['color'] = $variantes[0]['color'];

        $validated['existencia'] = array_sum(
            array_column($variantes, 'existencia')
        );
    }
}