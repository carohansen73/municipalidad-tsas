<?php

namespace App\Http\Controllers;

/*use App\Http\Requests\CreateRolRequest;
use App\Http\Requests\UpdateRolRequest;
use App\Repositories\RolRepository;*/
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolController extends AppBaseController
{

    public function index(Request $request)
    {
        $this->authorize('viewAny', Role::class);

        $rols = Role::all();

        return view('cms.rols.index')
            ->with('rols', $rols);
    }

    /**
     * Show the form for creating a new Rol.
     *
     * @return Response
     */
    public function create()
    {
        $this->authorize('create', Role::class);

        $permisos= Permission::orderBy('orden','asc')->get();
        return view('cms.rols.create',compact('permisos'));
    }


    public function store(Request $request)
    {
        $this->authorize('create', Role::class);

        $input['name'] = $request->name;

        $rol = Role::create($input);

        // Spatie v6: los ids tienen que ser enteros; un string se interpreta como nombre de permiso
        $rol->syncPermissions(array_map('intval', $request->input('permissions', [])));

        Flash::success('El rol se guardo correctamente.');

        return redirect(route('rols.index'));
    }


    public function show($id)
    {
        $rol = Role::find($id);

        if (empty($rol)) {
            Flash::error('No se encontraron registros');

            return redirect(route('rols.index'));
        }

        $this->authorize('view', $rol);

        return view('cms.rols.show')->with('rol', $rol);
    }

    /**
     * Show the form for editing the specified Rol.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $rol = Role::find($id);

        if (empty($rol)) {
            Flash::error('No se encontraron registros');

            return redirect(route('rols.index'));
        }

        $this->authorize('update', $rol);

        $permisos= Permission::orderBy('orden','asc')->get();


        return view('cms.rols.edit', compact(['permisos','rol']));
    }


    public function update($id, Request $request)
    {
        $rol = Role::find($id);

        if (empty($rol)) {
            Flash::error('No se encontraron registros');

            return redirect(route('rols.index'));
        }

        $this->authorize('update', $rol);

        //$rol->update($request->all());
        // Spatie v6: los ids tienen que ser enteros; un string se interpreta como nombre de permiso
        $rol->syncPermissions(array_map('intval', $request->input('permissions', [])));
        Flash::success('El rol se guardo correctamente.');

        return redirect(route('rols.index'));
    }


    public function destroy($id)
    {
        $rol = Role::find($id);

        if (empty($rol)) {
            Flash::error('No se encontro el registro');

            return redirect(route('rols.index'));
        }

        $this->authorize('delete', $rol);

       $rol->delete();

        Flash::success('Rol eliminado correctamente.');

        return redirect(route('rols.index'));
    }
}
