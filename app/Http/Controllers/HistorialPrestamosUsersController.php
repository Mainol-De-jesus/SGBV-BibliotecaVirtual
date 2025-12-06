<?php

namespace App\Http\Controllers;

use App\Models\HistorialPrestamoUser;
use Illuminate\Http\Request;


class HistorialPrestamosUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         $prestamos = HistorialPrestamoUser::where('user_id', auth()->id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('prestamos.index', compact('prestamos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(HistorialPrestamoUser $historial_prestamos_users)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HistorialPrestamoUser $historial_prestamos_users)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HistorialPrestamoUser $historial_prestamos_users)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HistorialPrestamoUser $historial_prestamos_users)
    {
        //
    }
}
