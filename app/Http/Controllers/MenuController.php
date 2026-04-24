<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menu = Menu::all();

        return response()->json([
            'status' => 'success',
            'data' => [
                'menu' => $menu
            ]
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string',
                'price' => 'required|integer'
            ]);

            $menu = Menu::create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Menu created successfully',
                'data' => [
                    'menu' => $menu
                ]
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'name' => 'sometimes|string',
            'price' => 'sometimes|integer'
        ]);

        if (empty($data)) {
            return response()->json([
                'status' => 'failed',
                'message' => 'No data provided for update'
            ], 400);
        }

        $updated = $menu->update($data);

        if (!$updated) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Update failed'
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Menu updated successfully',
            'data' => [
                'menu' => $menu->fresh()
            ]
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $menu = Menu::find($id);

            if (!$menu) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Menu tidak ditemukan'
                ], 404);
            }

            $menu->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Menu deleted'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
